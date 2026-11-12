<?php

namespace Tests\Feature;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
    }

    public function test_student_can_register_and_read_the_profile(): void
    {
        $response = $this->postJson('/api/student/register', [
            'name' => 'Maya Adel',
            'email' => 'maya@school.test',
            'password' => 'ChangeMe!2026',
            'password_confirmation' => 'ChangeMe!2026',
        ]);

        $response->assertCreated()->assertJsonPath('data.email', 'maya@school.test');

        Auth::forgetGuards();

        $this->getJson('/api/student/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'maya@school.test');
    }

    public function test_login_rejects_a_wrong_password(): void
    {
        Student::factory()->create(['email' => 'maya@school.test']);

        $this->postJson('/api/student/login', [
            'email' => 'maya@school.test',
            'password' => 'wrong-password',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_student_can_enroll_only_in_an_active_course(): void
    {
        $student = Student::factory()->create();
        $active = Course::factory()->create(['status' => CourseStatus::Active, 'price' => 0]);
        $soon = Course::factory()->create(['status' => CourseStatus::Soon, 'price' => 0]);

        $this->actingAs($student, 'student')
            ->postJson("/api/student/courses/{$soon->id}/enroll")
            ->assertStatus(422);

        $this->actingAs($student, 'student')
            ->postJson("/api/student/courses/{$active->id}/enroll")
            ->assertCreated();

        $this->actingAs($student, 'student')
            ->postJson("/api/student/courses/{$active->id}/enroll")
            ->assertStatus(422);
    }

    public function test_lectures_are_visible_only_to_enrolled_students(): void
    {
        $course = Course::factory()->create();
        Lecture::query()->create([
            'course_id' => $course->id,
            'title' => 'Intro',
            'summary' => 'First meeting',
        ]);

        $enrolled = Student::factory()->create();
        $enrolled->courses()->attach($course->id);
        $other = Student::factory()->create();

        $this->actingAs($other, 'student')
            ->getJson("/api/student/courses/{$course->id}/lectures")
            ->assertForbidden();

        // A different student means a different browser session; reusing the
        // first one would (correctly) fail the session password-hash check.
        $this->flushSession();

        $this->actingAs($enrolled, 'student')
            ->getJson("/api/student/courses/{$course->id}/lectures")
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Intro');
    }

    public function test_public_course_list_does_not_include_teacher_contact_details(): void
    {
        $course = Course::factory()->create(['title' => 'History']);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'History')
            ->assertJsonMissing(['phone' => '5550199']);

        $this->assertNotNull($course->id);
    }
}
