<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Enums\CourseStatus;
use App\Filament\Resources\Admins\Pages\EditAdmin;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Student;
use App\Notifications\StudentResetPassword;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
    }

    private function makeAdmin(array $attributes = []): Admin
    {
        return Admin::query()->create(array_merge([
            'name' => 'Ada Admin',
            'email' => fake()->unique()->safeEmail(),
            'password' => 'ChangeMe!2026',
            'role' => AdminRole::SuperAdmin,
            'is_active' => true,
        ], $attributes));
    }

    // --- Logout ---------------------------------------------------------

    public function test_logout_invalidates_the_session(): void
    {
        Student::factory()->create(['email' => 'maya@school.test']);

        $this->postJson('/api/student/login', [
            'email' => 'maya@school.test',
            'password' => 'ChangeMe!2026',
        ])->assertOk();

        $sessionIdBeforeLogout = session()->getId();

        $this->postJson('/api/student/logout')->assertOk();

        $this->assertNotSame($sessionIdBeforeLogout, session()->getId());

        Auth::forgetGuards();

        $this->getJson('/api/student/me')->assertUnauthorized();
    }

    // --- Enrollment -----------------------------------------------------

    public function test_enrolling_twice_returns_a_friendly_error_not_a_server_error(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create(['status' => CourseStatus::Active, 'price' => 0]);

        $this->actingAs($student, 'student')
            ->postJson("/api/student/courses/{$course->id}/enroll")
            ->assertCreated();

        $this->actingAs($student, 'student')
            ->postJson("/api/student/courses/{$course->id}/enroll")
            ->assertStatus(422)
            ->assertJsonPath('message', 'You are already enrolled in this course.');

        $this->assertSame(1, $student->enrollments()->count());
    }

    // --- Admin lockout --------------------------------------------------

    public function test_the_last_active_admin_cannot_be_deactivated(): void
    {
        $admin = $this->makeAdmin();

        $this->expectException(ValidationException::class);

        $admin->update(['is_active' => false]);
    }

    public function test_the_last_active_admin_cannot_be_deleted(): void
    {
        $admin = $this->makeAdmin();

        try {
            $admin->delete();
            $this->fail('Deleting the last active admin should be blocked.');
        } catch (ValidationException) {
            $this->assertModelExists($admin);
        }
    }

    public function test_an_admin_can_be_deactivated_while_another_active_admin_exists(): void
    {
        $this->makeAdmin();
        $other = $this->makeAdmin();

        $other->update(['is_active' => false]);

        $this->assertFalse($other->refresh()->is_active);
    }

    public function test_an_admin_cannot_switch_off_their_own_active_toggle(): void
    {
        $admin = $this->makeAdmin();
        $other = $this->makeAdmin();

        $this->actingAs($admin, 'admin');
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(EditAdmin::class, ['record' => $admin->getRouteKey()])
            ->assertFormFieldDisabled('is_active');

        Livewire::test(EditAdmin::class, ['record' => $other->getRouteKey()])
            ->assertFormFieldEnabled('is_active');
    }

    // --- Student password reset ----------------------------------------

    public function test_forgot_password_sends_a_link_to_the_student_site(): void
    {
        Notification::fake();
        $student = Student::factory()->create(['email' => 'maya@school.test']);

        $this->postJson('/api/student/forgot-password', ['email' => 'MAYA@school.test'])
            ->assertOk();

        Notification::assertSentTo($student, StudentResetPassword::class, function (StudentResetPassword $notification) use ($student) {
            $url = $notification->toMail($student)->actionUrl;

            return str_contains($url, '/reset-password?token=') && str_contains($url, 'email=maya%40school.test');
        });
    }

    public function test_forgot_password_does_not_reveal_whether_an_email_exists(): void
    {
        Notification::fake();
        Student::factory()->create(['email' => 'maya@school.test']);

        $known = $this->postJson('/api/student/forgot-password', ['email' => 'maya@school.test']);
        $unknown = $this->postJson('/api/student/forgot-password', ['email' => 'nobody@school.test']);

        $known->assertOk();
        $unknown->assertOk();
        $this->assertSame($known->json('message'), $unknown->json('message'));
    }

    public function test_student_can_reset_the_password_with_a_valid_token(): void
    {
        $student = Student::factory()->create(['email' => 'maya@school.test']);
        $token = Password::broker('students')->createToken($student);

        $this->postJson('/api/student/reset-password', [
            'token' => $token,
            'email' => 'maya@school.test',
            'password' => 'NewSecret!2027',
            'password_confirmation' => 'NewSecret!2027',
        ])->assertOk();

        $this->assertTrue(Hash::check('NewSecret!2027', $student->refresh()->password));
    }

    public function test_reset_password_rejects_an_invalid_token(): void
    {
        $student = Student::factory()->create(['email' => 'maya@school.test']);

        $this->postJson('/api/student/reset-password', [
            'token' => 'not-a-real-token',
            'email' => 'maya@school.test',
            'password' => 'NewSecret!2027',
            'password_confirmation' => 'NewSecret!2027',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        $this->assertTrue(Hash::check('ChangeMe!2026', $student->refresh()->password));
    }

    // --- Security headers ----------------------------------------------

    public function test_hsts_is_sent_only_over_https(): void
    {
        $this->get('https://localhost/up')->assertHeader('Strict-Transport-Security');
        $this->get('http://localhost/up')->assertHeaderMissing('Strict-Transport-Security');
    }
}
