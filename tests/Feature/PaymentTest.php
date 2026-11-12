<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Enums\CourseStatus;
use App\Enums\PaymentStatus;
use App\Filament\Resources\PaymentMethods\Pages\CreatePaymentMethod;
use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Payment;
use App\Models\PaymentMethod;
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

        // The migration adds Bank transfer / PalPay / Jawwal Pay (inactive, no
        // details in tests) and Cash (active).
        $this->bank = PaymentMethod::query()->create([
            'name' => 'Bank of Palestine',
            'instructions' => "Account name: Northline School\nAccount 123456",
            'requires_reference' => true,
            'requires_receipt' => true,
            'is_active' => true,
            'sort_order' => -1,
        ]);
    }

    private PaymentMethod $bank;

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
            'payment_method_id' => $this->bank->id,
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

    public function test_only_active_methods_are_offered_in_the_admins_order(): void
    {
        $this->getJson('/api/payment-methods')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Bank of Palestine')
            ->assertJsonPath('data.0.instructions', "Account name: Northline School\nAccount 123456")
            ->assertJsonPath('data.0.requires_reference', true)
            ->assertJsonPath('data.1.name', 'Cash at the school office')
            ->assertJsonPath('data.1.requires_receipt', false);
    }

    public function test_cash_needs_no_reference_or_receipt(): void
    {
        $cash = PaymentMethod::query()->where('name', 'Cash at the school office')->sole();

        $this->submitPayment(Student::factory()->create(), $this->paidCourse(), [
            'payment_method_id' => $cash->id,
            'reference' => '',
            'receipt' => null,
        ])->assertCreated()->assertJsonPath('data.method_label', 'Cash at the school office');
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

        $inactive = PaymentMethod::query()->where('name', 'PalPay')->sole();

        $this->submitPayment($student, $course, ['payment_method_id' => $inactive->id])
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
                'payment_method_id' => PaymentMethod::query()->where('name', 'Cash at the school office')->value('id'),
                'reference' => 'Office receipt 41',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('payments', ['student_id' => $student->id, 'status' => 'approved', 'method' => 'Cash at the school office']);
        $this->assertDatabaseHas('enrollments', ['student_id' => $student->id, 'course_id' => $course->id]);
    }

    public function test_admin_adds_a_payment_method_and_students_see_it(): void
    {
        $this->actingAs($this->admin(), 'admin');
        Filament::setCurrentPanel('admin');

        Livewire::test(CreatePaymentMethod::class)
            ->fillForm([
                'name' => 'Jawwal Pay',
                'instructions' => 'Wallet number: 0599 000 000',
                'requires_reference' => true,
                'requires_receipt' => true,
                'is_active' => true,
                'sort_order' => 5,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->get('/admin/payment-methods')->assertOk()->assertSee('Wallet number');

        $names = collect($this->getJson('/api/payment-methods')->json('data'))->pluck('name');
        $this->assertContains('Jawwal Pay', $names->all());
    }

    public function test_deleting_a_method_keeps_its_name_on_past_payments(): void
    {
        $this->submitPayment(Student::factory()->create(), $this->paidCourse())->assertCreated();

        $this->bank->delete();

        $payment = Payment::query()->sole();
        $this->assertNull($payment->payment_method_id);
        $this->assertSame('Bank of Palestine', $payment->methodLabel());
    }

    public function test_teachers_cannot_manage_payment_methods(): void
    {
        $this->actingAs(Teacher::factory()->create(['is_active' => true]), 'teacher')
            ->get('/admin/payment-methods')
            ->assertRedirect('/admin/login');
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
