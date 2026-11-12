<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Enums\CourseStatus;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use App\Notifications\PaymentReviewed;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeader('origin', 'http://localhost');
        Storage::fake(Payment::RECEIPT_DISK);
        Notification::fake();
        config(['school.payment_methods.bank_transfer.instructions' => "Bank of Palestine\nAccount 123456"]);
    }

    private function paidCourse(): Course
    {
        return Course::factory()->create(['status' => CourseStatus::Active, 'price' => 120]);
    }

    private function admin(): Admin
    {
        $admin = Admin::query()->create([
            'name' => 'Ada Admin',
            'email' => 'ada@school.test',
            'password' => 'ChangeMe!2026',
            'role' => AdminRole::SuperAdmin,
            'is_active' => true,
        ]);
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

        return $admin;
    }

    private function submitPayment(Student $student, Course $course, array $overrides = []): \Illuminate\Testing\TestResponse
    {
        return $this->actingAs($student, 'student')->post("/api/student/courses/{$course->id}/payments", array_merge([
            'method' => 'bank_transfer',
            'reference' => 'TRX-998877',
            'receipt' => UploadedFile::fake()->image('receipt.jpg'),
        ], $overrides), ['Accept' => 'application/json']);
    }

    public function test_paid_course_cannot_be_joined_with_the_free_enroll_button(): void
    {
        $course = $this->paidCourse();

        $this->actingAs(Student::factory()->create(), 'student')
            ->postJson("/api/student/courses/{$course->id}/enroll")
            ->assertForbidden()
            ->assertJsonPath('message', 'This course requires payment. Send your payment proof to enroll.');

        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_only_configured_methods_are_offered(): void
    {
        $keys = collect($this->getJson('/api/payment-methods')->assertOk()->json('data'))->pluck('key')->all();

        // PalPay / Jawwal Pay have no account details configured in this test.
        $this->assertSame(['bank_transfer', 'cash'], $keys);
    }

    public function test_student_sends_proof_and_it_waits_for_review(): void
    {
        $course = $this->paidCourse();
        $student = Student::factory()->create();

        $this->submitPayment($student, $course)
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.amount', 120);

        $payment = Payment::query()->sole();
        Storage::disk(Payment::RECEIPT_DISK)->assertExists($payment->receipt);
        $this->assertStringStartsWith("payments/{$student->id}/", $payment->receipt);

        // Still no access until an admin approves.
        $this->getJson("/api/student/courses/{$course->id}/lectures")->assertForbidden();

        // A second proof while one is pending is refused.
        $this->submitPayment($student, $course)
            ->assertStatus(422)
            ->assertJsonPath('message', 'Your payment for this course is already waiting for review.');
    }

    public function test_receipt_and_reference_are_required_for_transfers(): void
    {
        $course = $this->paidCourse();
        $student = Student::factory()->create();

        $this->submitPayment($student, $course, ['receipt' => null])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Please attach a photo or PDF of the payment receipt.');

        $this->submitPayment($student, $course, ['reference' => ''])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Please enter the transfer reference number.');

        $this->submitPayment($student, $course, ['method' => 'palpay'])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Please choose one of the listed payment methods.');
    }

    public function test_receipt_must_be_an_image_or_pdf(): void
    {
        $this->submitPayment(Student::factory()->create(), $this->paidCourse(), [
            'receipt' => UploadedFile::fake()->create('evil.svg', 5, 'image/svg+xml'),
        ])->assertStatus(422)->assertJsonValidationErrors('receipt');
    }

    public function test_unverified_student_cannot_pay(): void
    {
        $this->submitPayment(Student::factory()->unverified()->create(), $this->paidCourse())
            ->assertForbidden();
    }

    public function test_admin_approval_enrolls_the_student_and_emails_them(): void
    {
        $course = $this->paidCourse();
        $student = Student::factory()->create();
        $this->submitPayment($student, $course)->assertCreated();
        $payment = Payment::query()->sole();
        $this->flushSession();

        $this->actingAs($this->admin(), 'admin');
        Filament::setCurrentPanel('admin');

        Livewire::test(ListPayments::class)
            ->assertCanSeeTableRecords([$payment])
            ->callTableAction('approve', $payment)
            ->assertHasNoTableActionErrors();

        $this->assertSame(PaymentStatus::Approved, $payment->refresh()->status);
        $this->assertDatabaseHas('enrollments', ['student_id' => $student->id, 'course_id' => $course->id]);
        Notification::assertSentTo($student, PaymentReviewed::class);
    }

    public function test_admin_rejection_lets_the_student_send_a_new_proof(): void
    {
        $course = $this->paidCourse();
        $student = Student::factory()->create();
        $this->submitPayment($student, $course)->assertCreated();
        $payment = Payment::query()->sole();
        $this->flushSession();

        $this->actingAs($this->admin(), 'admin');
        Filament::setCurrentPanel('admin');

        Livewire::test(ListPayments::class)
            ->callTableAction('reject', $payment, data: ['reason' => 'Reference not found'])
            ->assertHasNoTableActionErrors();

        $this->assertSame(PaymentStatus::Rejected, $payment->refresh()->status);
        $this->assertSame('Reference not found', $payment->rejection_reason);
        $this->assertDatabaseCount('enrollments', 0);
        Notification::assertSentTo($student, PaymentReviewed::class);

        $this->flushSession();
        $this->submitPayment($student, $course, ['reference' => 'TRX-NEW'])->assertCreated();
    }

    public function test_admin_can_record_a_cash_payment_and_enroll_directly(): void
    {
        $course = $this->paidCourse();
        $student = Student::factory()->create();

        $this->actingAs($this->admin(), 'admin');
        Filament::setCurrentPanel('admin');

        Livewire::test(ListPayments::class)
            ->callAction('recordPayment', data: [
                'student_id' => $student->id,
                'course_id' => $course->id,
                'amount' => 120,
                'method' => 'cash',
                'reference' => 'Office receipt 41',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('payments', ['student_id' => $student->id, 'status' => 'approved', 'method' => 'cash']);
        $this->assertDatabaseHas('enrollments', ['student_id' => $student->id, 'course_id' => $course->id]);
    }

    public function test_teachers_cannot_see_payments(): void
    {
        $this->actingAs(Teacher::factory()->create(['is_active' => true]), 'teacher')
            ->get('/admin/payments')
            ->assertRedirect('/admin/login');
    }

    public function test_receipts_are_not_publicly_reachable(): void
    {
        $this->submitPayment(Student::factory()->create(), $this->paidCourse())->assertCreated();
        $payment = Payment::query()->sole();

        $this->flushSession();
        // Private disk: no URL without a short-lived signature (Laravel answers 403).
        $this->assertContains($this->get('/storage/'.$payment->receipt)->status(), [403, 404]);
    }
}
