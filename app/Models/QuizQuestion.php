<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizQuestion extends Model
{
    protected $fillable = [
        'quiz_id',
        'text',
        'options',
        'points',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'points' => 'integer',
            'position' => 'integer',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function correctIndex(): ?int
    {
        foreach (array_values($this->options ?? []) as $index => $option) {
            if (! empty($option['is_correct'])) {
                return $index;
            }
        }

        return null;
    }

    /** @return list<string> option texts only: what a student may see. */
    public function optionTexts(): array
    {
        return array_map(fn (array $option): string => (string) ($option['text'] ?? ''), array_values($this->options ?? []));
    }
}
