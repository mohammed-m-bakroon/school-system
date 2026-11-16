<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    public const STUDENT = 'student';

    public const TEACHER = 'teacher';

    public const MAX_LENGTH = 2000;

    protected $fillable = [
        'conversation_id',
        'sender',
        'body',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }
}
