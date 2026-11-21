<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Models\Admin;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\ChatMessage;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Lecture;
use App\Models\LectureProgress;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * Every student API endpoint and panel page must run the same number of
 * queries whether there are 2 or 6 of everything (no N+1 queries).
 */
class QueryCountTest extends TestCase
{
    use DatabaseMigrations;

    private function seedData(int $n): array
    {
        Queue::fake();
        \Illuminate\Support\Facades\Storage::fake('local')->put('x', 'x');
        \Illuminate\Support\Facades\Storage::fake('public');
        $method = PaymentMethod::query()->create(['name' => 'Bank', 'instructions' => 'x', 'is_active' => true, 'sort_order' => 1]);
        $teachers = Teacher::factory()->count($n)->create(['is_active' => true]);
        $students = Student::factory()->count($n)->create();
        $courses = Course::factory()->count($n)->create(['status' => 'active']);

        foreach ($courses as $c => $course) {
            $course->teachers()->attach($teachers->pluck('id'));
            foreach ($students as $student) {
                $student->courses()->attach($course->id);
                Payment::query()->create(['student_id' => $student->id, 'course_id' => $course->id, 'amount' => 10, 'payment_method_id' => $method->id, 'method' => 'Bank', 'status' => 'pending']);
            }
            for ($i = 0; $i < $n; $i++) {
                $lecture = Lecture::query()->create(['course_id' => $course->id, 'title' => "L$i"]);
                foreach ($students as $student) {
                    LectureProgress::query()->create(['student_id' => $student->id, 'lecture_id' => $lecture->id, 'started_at' => now(), 'watched_percent' => 40, 'last_watched_at' => now(), 'position_seconds' => 10, 'duration_seconds' => 100]);
                }
                $quiz = Quiz::query()->create(['course_id' => $course->id, 'lecture_id' => $lecture->id, 'title' => "Q$i", 'pass_mark' => 50, 'max_attempts' => 3, 'is_published' => true]);
                QuizQuestion::query()->create(['quiz_id' => $quiz->id, 'text' => '1+1', 'options' => [['text' => '2', 'correct' => true], ['text' => '3', 'correct' => false]], 'points' => 1, 'position' => 1]);
                foreach ($students as $student) {
                    QuizAttempt::query()->create(['quiz_id' => $quiz->id, 'student_id' => $student->id, 'answers' => [], 'score' => 1, 'max_score' => 1, 'percent' => 100, 'passed' => true, 'started_at' => now(), 'submitted_at' => now()]);
                }
                $assignment = Assignment::query()->create(['course_id' => $course->id, 'teacher_id' => $teachers[0]->id, 'title' => "A$i", 'due_at' => now()->addDay(), 'max_score' => 10]);
                foreach ($students as $student) {
                    AssignmentSubmission::query()->create(['assignment_id' => $assignment->id, 'student_id' => $student->id, 'file_path' => 'x', 'file_name' => 'x.jpg', 'mime_type' => 'image/jpeg', 'size' => 1, 'submitted_at' => now(), 'is_late' => false]);
                }
                CourseMaterial::query()->create(['course_id' => $course->id, 'lecture_id' => $lecture->id, 'title' => "M$i", 'file_path' => 'x', 'file_name' => 'x.pdf', 'mime_type' => 'application/pdf', 'size' => 1, 'author_type' => 'admin', 'author_name' => 'A']);
                Announcement::query()->create(['course_id' => $course->id, 'title' => "N$i", 'body' => 'b', 'author_type' => 'admin', 'author_name' => 'A']);
                Contact::query()->create(['course_id' => $course->id, 'name' => 'c', 'email' => "c$c$i@x.test", 'message' => 'm']);
            }
        }
        foreach ($teachers as $teacher) {
            foreach ($students as $student) {
                $conversation = Conversation::query()->create(['student_id' => $student->id, 'teacher_id' => $teacher->id, 'last_message_at' => now()]);
                ChatMessage::query()->create(['conversation_id' => $conversation->id, 'sender' => 'student', 'body' => 'hi']);
                ChatMessage::query()->create(['conversation_id' => $conversation->id, 'sender' => 'teacher', 'body' => 'hello']);
            }
        }
        $admin = Admin::query()->create(['name' => 'Ada', 'email' => 'ada@school.test', 'password' => 'ChangeMe!2026', 'role' => AdminRole::SuperAdmin, 'is_active' => true]);
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

        return [$students[0], $teachers[0], $courses[0], $admin];
    }

    private function measure(callable $request): array
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $status = $request();
        $log = DB::getQueryLog();
        DB::disableQueryLog();
        $shapes = [];
        foreach ($log as $q) {
            $shape = preg_replace('/\s+/', ' ', $q['query']);
            $shapes[$shape] = ($shapes[$shape] ?? 0) + 1;
        }
        arsort($shapes);

        return [count($log), $status, $shapes];
    }

    private function runAt(int $n): array
    {
        $this->artisan("migrate:fresh");
        [$student, $teacher, $course, $admin] = $this->seedData($n);
        $c = $course->id;
        $t = $teacher->id;
        $out = [];
        $api = ['/api/courses', "/api/courses/$c", '/api/teachers', "/api/teachers/$t", '/api/payment-methods'];
        $studentApi = ['/api/student/me', '/api/student/courses', "/api/student/courses/$c/lectures", '/api/student/announcements', "/api/student/courses/$c/materials", "/api/student/courses/$c/announcements", '/api/student/chats', '/api/student/chats/unread', "/api/student/chats/$t", "/api/student/courses/$c/assignments", "/api/student/courses/$c/quizzes", '/api/student/payments', '/api/student/continue-watching', "/api/student/courses/$c/certificate", '/api/student/grades'];
        foreach ($api as $url) {
            $this->app['auth']->forgetGuards();
            $out[preg_replace('#/\d+#', '/{id}', $url)] = $this->measure(fn () => $this->getJson($url)->status());
        }
        foreach ($studentApi as $url) {
            $out[preg_replace('#/\d+#', '/{id}', $url)] = $this->measure(fn () => $this->actingAs($student, 'student')->getJson($url)->status());
        }
        foreach (['/admin', '/admin/students', '/admin/courses', '/admin/lectures', '/admin/payments', '/admin/teachers', '/admin/quizzes', '/admin/announcements', '/admin/course-materials', '/admin/contacts', '/admin/admins', '/admin/payment-methods'] as $url) {
            $out[preg_replace('#/\d+#', '/{id}', $url)] = $this->measure(fn () => $this->actingAs($admin, 'admin')->get($url)->status());
        }
        $this->actingAs($admin, 'admin');
        \Filament\Facades\Filament::setCurrentPanel('admin');
        foreach (['Admins\Pages\ListAdmins', 'Announcements\Pages\ListAnnouncements', 'Contacts\Pages\ListContacts', 'CourseMaterials\Pages\ListCourseMaterials', 'Courses\Pages\ListCourses', 'Lectures\Pages\ListLectures', 'PaymentMethods\Pages\ListPaymentMethods', 'Payments\Pages\ListPayments', 'Quizzes\Pages\ListQuizzes', 'Students\Pages\ListStudents', 'Teachers\Pages\ListTeachers'] as $page) {
            $class = 'App\\Filament\\Resources\\'.$page;
            $out['livewire admin '.class_basename($class)] = $this->measure(fn () => \Livewire\Livewire::test($class)->assertOk() ? 'ok' : 'x');
        }
        foreach (['', '/lectures', '/students', '/assignments', '/quizzes', '/announcements', '/course-materials', '/results', '/messages'] as $page) {
            $url = "/teacher/$c$page";
            $out[preg_replace('#/\d+#', '/{id}', $url)] = $this->measure(fn () => $this->actingAs($teacher, 'teacher')->get($url)->status());
        }

        return $out;
    }

    public function test_pages_run_the_same_number_of_queries_however_much_data_there_is(): void
    {
        $this->withHeader('origin', 'http://localhost');
        $small = $this->runAt(2);
        $big = $this->runAt(6);

        $grows = [];
        foreach ($small as $url => [$queries]) {
            [$more, , $shapes] = $big[$url];
            if ($more > $queries) {
                $grows[$url] = "$queries -> $more queries; most repeated: ".array_key_first($shapes);
            }
        }

        $this->assertSame([], $grows);
    }
}
