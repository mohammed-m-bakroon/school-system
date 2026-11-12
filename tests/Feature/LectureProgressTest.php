<?php

namespace Tests\Feature;

use App\Enums\LectureVideoType;
use App\Filament\Teacher\Resources\Students\Pages\ListStudents;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\LectureProgress;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LectureProgressTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    /** @var list<Lecture> */
    private array $lectures;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');

        $this->course = Course::factory()->create();
        $this->lectures = collect(['One', 'Two', 'Three', 'Four'])->map(fn (string $title) => Lecture::query()->create([
            'course_id' => $this->course->id,
            'title' => $title,
        ]))->all();

        $this->student = Student::factory()->create();
        $this->student->courses()->attach($this->course->id);
    }

    public function test_student_can_mark_a_lecture_completed_and_undo_it(): void
    {
        $lecture = $this->lectures[0];

        $this->actingAs($this->student, 'student')
            ->postJson("/api/student/lectures/{$lecture->id}/progress", ['completed' => true])
            ->assertOk()
            ->assertJsonPath('data.completed', true);

        $completed = collect($this->getJson("/api/student/courses/{$this->course->id}/lectures")->json('data'))
            ->pluck('completed', 'id');
        $this->assertTrue($completed[$lecture->id]);
        $this->assertFalse($completed[$this->lectures[1]->id]);

        $this->postJson("/api/student/lectures/{$lecture->id}/progress", ['completed' => false])
            ->assertJsonPath('data.completed', false);

        $this->assertNull(LectureProgress::query()->sole()->completed_at);
    }

    public function test_course_list_shows_completed_count(): void
    {
        foreach (array_slice($this->lectures, 0, 3) as $lecture) {
            LectureProgress::query()->create([
                'student_id' => $this->student->id,
                'lecture_id' => $lecture->id,
                'completed_at' => now(),
            ]);
        }

        $this->actingAs($this->student, 'student')
            ->getJson('/api/student/courses')
            ->assertJsonPath('data.0.lectures_count', 4)
            ->assertJsonPath('data.0.completed_lectures_count', 3);
    }

    public function test_pressing_play_records_that_the_student_started(): void
    {
        $lecture = $this->lectures[1];
        $lecture->update(['video_type' => LectureVideoType::Url, 'video_url' => 'https://youtu.be/dQw4w9WgXcQ']);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/lectures/{$lecture->id}/playback")
            ->assertOk();

        $progress = LectureProgress::query()->sole();
        $this->assertNotNull($progress->started_at);
        $this->assertNull($progress->completed_at);
    }

    public function test_student_not_enrolled_cannot_record_progress(): void
    {
        $this->actingAs(Student::factory()->create(), 'student')
            ->postJson("/api/student/lectures/{$this->lectures[0]->id}/progress", ['completed' => true])
            ->assertForbidden();

        $this->assertDatabaseCount('lecture_progress', 0);
    }

    public function test_teacher_sees_progress_of_their_students(): void
    {
        LectureProgress::query()->create([
            'student_id' => $this->student->id,
            'lecture_id' => $this->lectures[0]->id,
            'completed_at' => now(),
        ]);

        $teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true]);
        $this->actingAs($teacher, 'teacher');
        Filament::setCurrentPanel('teacher');

        Livewire::test(ListStudents::class)
            ->assertCanSeeTableRecords([$this->student])
            ->assertSee('1 / 4 lectures (25%)');
    }
}
