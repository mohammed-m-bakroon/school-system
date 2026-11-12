<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    use HasFactory;

    /** Private disk: receipts can show bank details, so they are never public. */
    public const RECEIPT_DISK = 'local';

    protected $fillable = [
        'student_id',
        'course_id',
        'amount',
        'payment_method_id',
        'method',
        'reference',
        'receipt',
        'note',
        'status',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'status' => PaymentStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(function (Payment $payment): void {
            if ($payment->receipt) {
                Storage::disk(self::RECEIPT_DISK)->delete($payment->receipt);
            }
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by');
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /** The method's name when the student paid (kept even if the method is later renamed or deleted). */
    public function methodLabel(): string
    {
        return (string) $this->method;
    }
}
