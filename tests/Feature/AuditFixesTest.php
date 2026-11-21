<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Enums\CourseStatus;
use App\Filament\Forms\PhotoUpload;
use App\Filament\Teacher\Resources\Lectures\Pages\CreateLecture;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\Teacher;
use App\Notifications\StudentResetPassword;
use App\Notifications\StudentVerifyEmail as VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Regression tests for the findings in the 2026-11-12 security audit.
 */
class AuditFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
    }

    private function signIn(Student $student, string $password = 'ChangeMe!2026'): void
    {
        $this->postJson('/api/student/login', [
            'email' => $student->email,
            'password' => $password,
        ])->assertOk();

        // The first authenticated request stores the password hash in the session.
        $this->getJson('/api/student/me')->assertOk();
    }

    // --- H-1: no SVG (or other script-capable) photo uploads ---------------

    public function test_photo_uploads_only_accept_raster_images(): void
    {
        $this->assertSame(['image/jpeg', 'image/png', 'image/webp'], PhotoUpload::make('x')->getAcceptedFileTypes());
    }

    public function test_a_teacher_cannot_upload_an_svg_lecture_photo(): void
    {
        Storage::fake('public');
        $course = Course::factory()->create(['status' => CourseStatus::Active]);
        $teacher = Teacher::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $this->actingAs($teacher, 'teacher');
        $this->useTeacherPanel($course);

        $svg = UploadedFile::fake()->createWithContent(
            'photo.svg',
            '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(document.domain)</script></svg>',
        );

        Livewire::test(CreateLecture::class)
            ->fillForm(['title' => 'Fractions', 'photo' => $svg])
            ->call('create')
            ->assertHasFormErrors(['photo']);

        $this->assertSame(0, Lecture::query()->count());
    }

    public function test_the_upload_folder_blocks_script_capable_files(): void
    {
        $rules = file_get_contents(storage_path('app/public/.htaccess'));

        $this->assertStringContainsString('svgz?', $rules);
        $this->assertStringContainsString('Require all denied', $rules);
        $this->assertStringContainsString('sandbox', $rules);
    }

    // --- M-1: reset links never follow the Host header ---------------------

    public function test_reset_link_uses_app_url_even_with_a_forged_host(): void
    {
        Notification::fake();
        $student = Student::factory()->create(['email' => 'maya@school.test']);

        $this->postJson('http://attacker.example/api/student/forgot-password', ['email' => 'maya@school.test'])
            ->assertOk();

        Notification::assertSentTo($student, StudentResetPassword::class, function (StudentResetPassword $notification) use ($student) {
            $url = $notification->toMail($student)->actionUrl;

            return str_starts_with($url, rtrim(config('app.url'), '/').'/reset-password?')
                && ! str_contains($url, 'attacker.example');
        });
    }

    // --- M-2: a password change signs out other sessions ------------------

    public function test_other_sessions_are_signed_out_after_a_password_change(): void
    {
        $student = Student::factory()->create();
        $this->signIn($student);

        // The password changes somewhere else (a reset, or another device).
        $student->forceFill(['password' => 'NewSecret!2027'])->save();
        Auth::forgetGuards();

        $this->getJson('/api/student/me')->assertUnauthorized();
    }

    public function test_changing_your_own_password_keeps_you_signed_in(): void
    {
        $student = Student::factory()->create();
        $this->signIn($student);

        $this->postJson('/api/student/me', [
            'current_password' => 'ChangeMe!2026',
            'password' => 'NewSecret!2027',
            'password_confirmation' => 'NewSecret!2027',
        ])->assertOk();

        Auth::forgetGuards();

        $this->getJson('/api/student/me')->assertOk();
        $this->assertTrue(Hash::check('NewSecret!2027', $student->refresh()->password));
    }

    public function test_signing_in_as_another_student_without_logging_out_works(): void
    {
        $first = Student::factory()->create();
        $second = Student::factory()->create();

        $this->signIn($first);
        Auth::forgetGuards();
        $this->signIn($second);
        Auth::forgetGuards();

        $this->getJson('/api/student/me')->assertOk()->assertJsonPath('data.email', $second->email);
    }

    // --- M-3: email or password changes need the current password ---------

    public function test_changing_the_password_requires_the_current_password(): void
    {
        $student = Student::factory()->create();
        $this->signIn($student);

        $this->postJson('/api/student/me', [
            'password' => 'NewSecret!2027',
            'password_confirmation' => 'NewSecret!2027',
        ])->assertUnprocessable()->assertJsonValidationErrors('current_password');

        $this->postJson('/api/student/me', [
            'current_password' => 'wrong-password',
            'password' => 'NewSecret!2027',
            'password_confirmation' => 'NewSecret!2027',
        ])->assertUnprocessable()->assertJsonValidationErrors('current_password');

        $this->assertTrue(Hash::check('ChangeMe!2026', $student->refresh()->password));
    }

    public function test_changing_the_email_requires_the_current_password(): void
    {
        $student = Student::factory()->create(['email' => 'maya@school.test']);
        $this->signIn($student);

        $this->postJson('/api/student/me', ['email' => 'thief@example.com'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('current_password');

        $this->assertSame('maya@school.test', $student->refresh()->email);
    }

    public function test_other_profile_fields_do_not_need_the_current_password(): void
    {
        $student = Student::factory()->create(['email' => 'maya@school.test']);
        $this->signIn($student);

        // The profile form always sends the (unchanged) email.
        $this->postJson('/api/student/me', ['name' => 'Maya Adel', 'email' => 'MAYA@school.test'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Maya Adel');
    }

    // --- L-3: email verification ------------------------------------------

    public function test_registration_sends_one_verification_email(): void
    {
        Notification::fake();

        $this->postJson('/api/student/register', [
            'name' => 'Maya Adel',
            'email' => 'maya@school.test',
            'password' => 'ChangeMe!2026',
            'password_confirmation' => 'ChangeMe!2026',
        ])->assertCreated()->assertJsonPath('data.email_verified', false);

        Notification::assertSentToTimes(Student::query()->firstOrFail(), VerifyEmail::class, 1);
    }

    public function test_an_unverified_student_cannot_enroll(): void
    {
        $course = Course::factory()->create(['status' => CourseStatus::Active]);
        $student = Student::factory()->unverified()->create();
        $this->signIn($student);

        $this->postJson("/api/student/courses/{$course->id}/enroll")
            ->assertForbidden()
            ->assertJsonPath('message', 'Please verify your email address before enrolling.');
    }

    public function test_the_signed_link_verifies_the_email(): void
    {
        $student = Student::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $student->id,
            'hash' => sha1($student->email),
        ]);

        $this->get($url)->assertRedirect('/my-courses?verified=1');
        $this->assertTrue($student->refresh()->hasVerifiedEmail());
    }

    public function test_a_tampered_or_unsigned_link_does_not_verify(): void
    {
        $student = Student::factory()->unverified()->create();

        $wrongHash = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $student->id,
            'hash' => sha1('someone-else@example.com'),
        ]);
        $this->get($wrongHash)->assertRedirect('/my-courses?verified=invalid');

        $this->get("/api/student/email/verify/{$student->id}/".sha1($student->email))->assertForbidden();

        $this->assertFalse($student->refresh()->hasVerifiedEmail());
    }

    public function test_changing_the_email_requires_verifying_it_again(): void
    {
        Notification::fake();
        $student = Student::factory()->create();
        $this->signIn($student);

        $this->postJson('/api/student/me', [
            'email' => 'new-address@example.com',
            'current_password' => 'ChangeMe!2026',
        ])->assertOk()->assertJsonPath('data.email_verified', false);

        Notification::assertSentTo($student->refresh(), VerifyEmail::class);
    }

    // --- L-2: password spraying from one IP --------------------------------

    public function test_one_ip_cannot_spray_passwords_across_many_accounts(): void
    {
        foreach (range(1, 20) as $i) {
            $this->postJson('/api/student/login', ['email' => "user{$i}@example.com", 'password' => 'Summer2026!'])
                ->assertUnprocessable();
        }

        $this->postJson('/api/student/login', ['email' => 'user21@example.com', 'password' => 'Summer2026!'])
            ->assertTooManyRequests();
    }

    // --- L-4: Content-Security-Policy --------------------------------------

    public function test_the_student_site_sends_a_strict_content_security_policy(): void
    {
        $this->withoutVite();

        $policy = $this->get('/courses')->assertOk()->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("script-src 'self'", $policy);
        $this->assertStringContainsString("object-src 'none'", $policy);
        $this->assertStringNotContainsString('unsafe-inline', $policy);
    }

    public function test_the_student_site_serves_its_own_fonts_and_allows_the_offline_worker(): void
    {
        $this->withoutVite();

        $response = $this->get('/courses')->assertOk();
        $policy = $response->headers->get('Content-Security-Policy');

        $this->assertStringNotContainsString('fonts.googleapis.com', $policy);
        $this->assertStringNotContainsString('fonts.gstatic.com', $policy);
        $this->assertStringContainsString("worker-src 'self'", $policy);
        $response->assertDontSee('fonts.googleapis.com');
    }

    public function test_other_responses_get_the_baseline_policy(): void
    {
        $this->getJson('/api/courses')
            ->assertOk()
            ->assertHeader('Content-Security-Policy', "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'");
    }

    // --- M-4: no seeded accounts; first admin via a command ----------------

    public function test_the_seeder_creates_no_accounts_or_data(): void
    {
        $this->seed();

        foreach (['admins', 'teachers', 'students', 'courses', 'lectures', 'contacts'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_create_admin_command_makes_an_active_super_admin(): void
    {
        $this->artisan('school:create-admin', ['--name' => 'Ada Admin', '--email' => 'ADA@School.test'])
            ->expectsQuestion('Password (8+ characters, upper and lower case letters and a number)', 'Str0ngPassword')
            ->expectsQuestion('Confirm password', 'Str0ngPassword')
            ->assertSuccessful();

        $admin = Admin::query()->where('email', 'ada@school.test')->firstOrFail();

        $this->assertSame(AdminRole::SuperAdmin, $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertTrue(Hash::check('Str0ngPassword', $admin->password));
    }

    public function test_create_admin_command_rejects_a_weak_password(): void
    {
        $this->artisan('school:create-admin', ['--name' => 'Ada Admin', '--email' => 'ada@school.test'])
            ->expectsQuestion('Password (8+ characters, upper and lower case letters and a number)', 'password')
            ->expectsQuestion('Confirm password', 'password')
            ->assertFailed();

        $this->assertDatabaseCount('admins', 0);
    }
}
