<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = [
        'student_id',
        'teacher_id',
        'last_message_at',
        'student_last_read_id',
        'teacher_last_read_id',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'student_last_read_id' => 'integer',
            'teacher_last_read_id' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(ChatMessage::class)->latestOfMany();
    }

    /** Messages from the other side that $reader has not seen yet. */
    public function unreadFor(string $reader): int
    {
        $lastRead = $reader === ChatMessage::STUDENT ? $this->student_last_read_id : $this->teacher_last_read_id;

        return $this->messages()
            ->where('sender', '!=', $reader)
            ->where('id', '>', $lastRead)
            ->count();
    }
}
