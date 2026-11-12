<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\AlreadyEnrolledException;
use App\Exceptions\SchoolException;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Student;
use App\Notifications\PaymentReviewed;
use App\Services\Contracts\EnrollmentServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Manual payments: the student pays by bank transfer, e-wallet or cash, sends
 * the proof, and an admin approves it. Approval is the only way a student
 * gets into a paid course (besides an admin enrolling them directly).
 */
class PaymentService
{
    public function __construct(private readonly EnrollmentServiceInterface $enrollments) {}

    /**
     * Methods a student can choose. A transfer method is hidden until its
     * account details are filled in, so students never see empty instructions.
     *
     * @return array<string, array{label: string, instructions: ?string, requires_reference: bool}>
     */
    public function availableMethods(): array
    {
        return collect(config('school.payment_methods', []))
            ->filter(fn (array $method, string $key): bool => $key === 'cash' || filled($method['instructions'] ?? null))
            ->map(fn (array $method): array => [
                'label' => (string) $method['label'],
                'instructions' => $method['instructions'] ?? null,
                'requires_reference' => (bool) ($method['requires_reference'] ?? false),
            ])
            ->all();
    }

    public function submit(Student $student, Course $course, string $method, ?string $reference, ?string $note, ?UploadedFile $receipt): Payment
    {
        $methods = $this->availableMethods();

        if (! isset($methods[$method])) {
            throw new SchoolException('Please choose one of the listed payment methods.');
        }

        if ($methods[$method]['requires_reference'] && blank($reference)) {
            throw new SchoolException('Please enter the transfer reference number.');
        }

        if ($method !== 'cash' && ! $receipt) {
            throw new SchoolException('Please attach a photo or PDF of the payment receipt.');
        }

        // One submission at a time per student and course (double clicks).
        return Cache::lock("payment-submit:{$student->id}:{$course->id}", 10)->block(5, function () use ($student, $course, $method, $reference, $note, $receipt) {
            $this->guardCanPay($student, $course);

            $path = $receipt?->store("payments/{$student->id}", Payment::RECEIPT_DISK);

            return Payment::query()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'amount' => $course->price,
                'method' => $method,
                'reference' => filled($reference) ? trim($reference) : null,
                'receipt' => $path ?: null,
                'note' => filled($note) ? trim($note) : null,
                'status' => PaymentStatus::Pending,
            ]);
        });
    }

    public function approve(Payment $payment, Admin $admin): Payment
    {
        $payment = DB::transaction(function () use ($payment, $admin) {
            /** @var Payment $locked */
            $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($locked->status !== PaymentStatus::Pending) {
                throw new SchoolException('This payment has already been reviewed.');
            }

            $locked->update([
                'status' => PaymentStatus::Approved,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            try {
                // The course may have closed since the student paid; they still get in.
                $this->enrollments->enroll($locked->student, $locked->course, requireActive: false);
            } catch (AlreadyEnrolledException) {
                // An admin enrolled them by hand meanwhile: nothing more to do.
            }

            return $locked;
        });

        $payment->student->notify(new PaymentReviewed($payment));

        return $payment;
    }

    public function reject(Payment $payment, Admin $admin, string $reason): Payment
    {
        $payment = DB::transaction(function () use ($payment, $admin, $reason) {
            /** @var Payment $locked */
            $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($locked->status !== PaymentStatus::Pending) {
                throw new SchoolException('This payment has already been reviewed.');
            }

            $locked->update([
                'status' => PaymentStatus::Rejected,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'rejection_reason' => trim($reason),
            ]);

            return $locked;
        });

        $payment->student->notify(new PaymentReviewed($payment));

        return $payment;
    }

    /** An admin records money received in person; the student is enrolled at once. */
    public function recordReceived(Admin $admin, Student $student, Course $course, int $amount, string $method, ?string $reference, ?string $note): Payment
    {
        return DB::transaction(function () use ($admin, $student, $course, $amount, $method, $reference, $note) {
            $payment = Payment::query()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'amount' => $amount,
                'method' => $method,
                'reference' => $reference,
                'note' => $note,
                'status' => PaymentStatus::Approved,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            try {
                $this->enrollments->enroll($student, $course, requireActive: false);
            } catch (AlreadyEnrolledException) {
                //
            }

            return $payment;
        });
    }

    private function guardCanPay(Student $student, Course $course): void
    {
        if ($course->status !== CourseStatus::Active) {
            throw new SchoolException('This course is not open for enrollment.');
        }

        if (! $course->requiresPayment()) {
            throw new SchoolException('This course is free. Use the Enroll button.');
        }

        if ($student->enrollments()->where('course_id', $course->id)->exists()) {
            throw new AlreadyEnrolledException('You are already enrolled in this course.');
        }

        $pending = Payment::query()
            ->where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->where('status', PaymentStatus::Pending)
            ->exists();

        if ($pending) {
            throw new SchoolException('Your payment for this course is already waiting for review.');
        }
    }
}
