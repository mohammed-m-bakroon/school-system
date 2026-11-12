<?php

namespace Tests\Feature;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The student site sends Accept-Language: ar, and the API answers in Arabic. */
class ArabicApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
    }

    public function test_validation_errors_come_back_in_arabic(): void
    {
        $this->withHeader('Accept-Language', 'ar')
            ->postJson('/api/student/register', ['name' => '', 'email' => 'not-an-email'])
            ->assertStatus(422)
            ->assertJsonPath('errors.name.0', 'حقل الاسم مطلوب.')
            ->assertJsonPath('errors.email.0', 'يجب أن يكون البريد الإلكتروني بريداً إلكترونياً صالحاً.');
    }

    public function test_wrong_login_is_reported_in_arabic(): void
    {
        $this->withHeader('Accept-Language', 'ar')
            ->postJson('/api/student/login', ['email' => 'nobody@school.test', 'password' => 'WrongPass1'])
            ->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
    }

    public function test_service_and_policy_messages_are_translated(): void
    {
        $student = Student::factory()->create();
        $paid = Course::factory()->create(['status' => CourseStatus::Active, 'price' => 50]);
        $free = Course::factory()->create(['status' => CourseStatus::Active, 'price' => 0]);
        $student->courses()->attach($free->id);

        $this->actingAs($student, 'student')->withHeader('Accept-Language', 'ar');

        // Policy denial (403).
        $this->postJson("/api/student/courses/{$paid->id}/enroll")
            ->assertForbidden()
            ->assertJsonPath('message', 'هذه الدورة مدفوعة. أرسل إثبات الدفع لتتمكن من التسجيل.');

        // Service exception (422).
        $this->postJson("/api/student/courses/{$free->id}/enroll")
            ->assertStatus(422)
            ->assertJsonPath('message', 'أنت مسجّل في هذه الدورة بالفعل.');
    }

    public function test_english_is_kept_when_the_site_is_in_english(): void
    {
        $this->withHeader('Accept-Language', 'en')
            ->postJson('/api/student/register', ['name' => ''])
            ->assertJsonPath('errors.name.0', 'The name field is required.');
    }
}
