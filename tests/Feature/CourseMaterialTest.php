<?php

namespace Tests\Feature;

use App\Filament\Teacher\Resources\CourseMaterials\Pages\CreateCourseMaterial;
use App\Filament\Teacher\Resources\CourseMaterials\Pages\ListCourseMaterials;
use App\Jobs\SendAnnouncementEmails;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CourseMaterialTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Lecture $lecture;

    private Teacher $teacher;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
        Storage::fake(CourseMaterial::DISK);
        Queue::fake();

        $this->course = Course::factory()->create(['title' => 'Physics']);
        $this->lecture = Lecture::query()->create(['course_id' => $this->course->id, 'title' => 'Week 1']);
        $this->teacher = Teacher::factory()->create(['course_id' => $this->course->id, 'is_active' => true, 'name' => 'Ms Huda']);
        $this->student = Student::factory()->create();
        $this->student->courses()->attach($this->course->id);
    }

    private function material(array $attributes = []): CourseMaterial
    {
        Storage::disk(CourseMaterial::DISK)->put('course-materials/book.pdf', '%PDF-1.4 book');

        return CourseMaterial::query()->create($attributes + [
            'course_id' => $this->course->id,
            'title' => 'Course book',
            'file_path' => 'course-materials/book.pdf',
            'file_name' => 'كتاب الفيزياء.pdf',
        ]);
    }

    private function asTeacher(): void
    {
        $this->actingAs($this->teacher, 'teacher');
        Filament::setCurrentPanel('teacher');
    }

    public function test_teacher_uploads_a_lecture_file_and_students_are_told(): void
    {
        $this->asTeacher();

        Livewire::test(CreateCourseMaterial::class)
            ->fillForm([
                'title' => 'Week 1 slides',
                'lecture_id' => $this->lecture->id,
                'file_path' => UploadedFile::fake()->create('slides.pdf', 200, 'application/pdf'),
                'description' => 'Read before Sunday.',
                'announce' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $material = CourseMaterial::query()->sole();
        $this->assertSame($this->course->id, $material->course_id);
        $this->assertSame($this->lecture->id, $material->lecture_id);
        $this->assertSame('slides.pdf', $material->file_name);
        $this->assertSame('Ms Huda', $material->author_name);
        Storage::disk(CourseMaterial::DISK)->assertExists($material->file_path);

        $announcement = Announcement::query()->sole();
        $this->assertSame('New file: Week 1 slides', $announcement->title);
        $this->assertSame($this->course->id, $announcement->course_id);
        Queue::assertPushed(SendAnnouncementEmails::class);
    }

    public function test_teacher_only_sees_their_own_course_files(): void
    {
        $own = $this->material();
        Storage::disk(CourseMaterial::DISK)->put('course-materials/other.pdf', 'x');
        $other = CourseMaterial::query()->create([
            'course_id' => Course::factory()->create()->id,
            'title' => 'Other course book',
            'file_path' => 'course-materials/other.pdf',
            'file_name' => 'other.pdf',
        ]);

        $this->asTeacher();

        Livewire::test(ListCourseMaterials::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$other]);
    }

    public function test_teacher_cannot_attach_a_file_to_another_courses_lecture(): void
    {
        $otherLecture = Lecture::query()->create(['course_id' => Course::factory()->create()->id, 'title' => 'Not mine']);
        $this->asTeacher();

        Livewire::test(CreateCourseMaterial::class)
            ->fillForm([
                'title' => 'Sneaky',
                'lecture_id' => $otherLecture->id,
                'file_path' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
            ])
            ->call('create')
            ->assertHasFormErrors(['lecture_id']);

        $this->assertDatabaseCount('course_materials', 0);
    }

    public function test_scripts_and_web_pages_cannot_be_uploaded(): void
    {
        $this->asTeacher();

        Livewire::test(CreateCourseMaterial::class)
            ->fillForm([
                'title' => 'Bad',
                'file_path' => UploadedFile::fake()->create('page.html', 1, 'text/html'),
            ])
            ->call('create')
            ->assertHasFormErrors(['file_path']);
    }

    public function test_enrolled_student_lists_and_downloads_files(): void
    {
        $book = $this->material();
        $slides = $this->material(['title' => 'Slides', 'lecture_id' => $this->lecture->id]);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/courses/{$this->course->id}/materials")
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['id' => $book->id, 'lecture_id' => null, 'opens_in_browser' => true])
            ->assertJsonFragment(['id' => $slides->id, 'lecture_id' => $this->lecture->id]);

        $response = $this->get("/api/student/materials/{$book->id}/download");
        $response->assertOk();
        $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
        $this->assertSame('%PDF-1.4 book', $response->streamedContent());

        $this->assertStringStartsWith(
            'attachment',
            $this->get("/api/student/materials/{$book->id}/download?download=1")->headers->get('Content-Disposition'),
        );
    }

    public function test_students_not_enrolled_cannot_see_or_download_files(): void
    {
        $book = $this->material();

        $this->actingAs(Student::factory()->create(), 'student')
            ->getJson("/api/student/courses/{$this->course->id}/materials")
            ->assertForbidden();
        $this->getJson("/api/student/materials/{$book->id}/download")->assertForbidden();
    }

    public function test_guests_cannot_download(): void
    {
        $book = $this->material();

        $this->getJson("/api/student/materials/{$book->id}/download")->assertUnauthorized();
    }

    public function test_deleting_or_replacing_a_file_removes_it_from_disk(): void
    {
        $material = $this->material();
        Storage::disk(CourseMaterial::DISK)->put('course-materials/v2.pdf', 'v2');

        $material->update(['file_path' => 'course-materials/v2.pdf']);
        Storage::disk(CourseMaterial::DISK)->assertMissing('course-materials/book.pdf');

        $material->delete();
        Storage::disk(CourseMaterial::DISK)->assertMissing('course-materials/v2.pdf');
    }

    public function test_bulk_delete_also_removes_the_files(): void
    {
        $material = $this->material();
        $this->asTeacher();

        Livewire::test(ListCourseMaterials::class)
            ->callTableBulkAction('delete', [$material]);

        $this->assertModelMissing($material);
        Storage::disk(CourseMaterial::DISK)->assertMissing('course-materials/book.pdf');
    }

    public function test_course_page_shows_the_course_news(): void
    {
        Announcement::query()->create(['course_id' => $this->course->id, 'title' => 'Quiz on Sunday', 'body' => 'Chapter 2.']);
        Announcement::query()->create(['course_id' => null, 'title' => 'School closed', 'body' => 'Holiday.']);

        $this->actingAs($this->student, 'student')
            ->getJson("/api/student/courses/{$this->course->id}/announcements")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Quiz on Sunday');
    }
}
