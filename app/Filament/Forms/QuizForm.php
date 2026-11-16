<?php

namespace App\Filament\Forms;

use App\Models\Lecture;
use Closure;
use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

/**
 * Quiz form shared by the admin panel (any course) and the teacher panel
 * (always the teacher's own course).
 */
class QuizForm
{
    public static function configure(Schema $schema, bool $forTeacher): Schema
    {
        return $schema->components([
            Section::make('Quiz')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    Select::make('course_id')
                        ->relationship('course', 'title')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->visible(! $forTeacher),
                    Select::make('lecture_id')
                        ->label('Lecture (optional)')
                        ->helperText('Show this quiz under one lecture.')
                        ->options(fn (Get $get): array => Lecture::query()
                            ->where('course_id', $forTeacher ? self::teacherCourseId() : ($get('course_id') ?? 0))
                            ->orderBy('starts_at')->orderBy('title')
                            ->pluck('title', 'id')->all())
                        ->searchable(),
                    TextInput::make('title')->required()->maxLength(160)->columnSpanFull(),
                    Textarea::make('description')->label('Instructions for students')->rows(3)->maxLength(2000)->columnSpanFull(),
                    TextInput::make('pass_mark')->label('Pass mark')->numeric()->minValue(0)->maxValue(100)->default(50)->suffix('%')->required(),
                    TextInput::make('time_limit_minutes')->label('Time limit')->numeric()->minValue(1)->maxValue(600)->suffix('minutes')->placeholder('No limit'),
                    TextInput::make('max_attempts')->label('Attempts allowed')->numeric()->minValue(1)->maxValue(20)->default(1)->required(),
                    DateTimePicker::make('available_until')->label('Closes at')->placeholder('Never'),
                    Toggle::make('is_published')
                        ->label('Published')
                        ->helperText('Students in the course see the quiz only when it is published.')
                        ->columnSpanFull(),
                ]),

            Section::make('Questions')
                ->description('Multiple choice: give each question at least two answers and mark exactly one as correct. For true/false, use two answers.')
                ->columnSpanFull()
                ->schema([
                    Repeater::make('questions')
                        ->hiddenLabel()
                        ->relationship()
                        ->orderColumn('position')
                        ->minItems(1)
                        ->addActionLabel('Add question')
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => filled($state['text'] ?? null) ? str($state['text'])->limit(70)->toString() : 'New question')
                        ->schema([
                            Textarea::make('text')->label('Question')->required()->rows(2)->maxLength(2000),
                            TextInput::make('points')->numeric()->minValue(1)->maxValue(100)->default(1)->required(),
                            Repeater::make('options')
                                ->label('Answers')
                                ->schema([
                                    TextInput::make('text')->hiddenLabel()->placeholder('Answer')->required()->maxLength(500)->columnSpan(3),
                                    Toggle::make('is_correct')->label('Correct')->inline(false),
                                ])
                                ->columns(4)
                                ->minItems(2)
                                ->maxItems(10)
                                ->defaultItems(4)
                                ->addActionLabel('Add answer')
                                ->reorderable()
                                ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                                    $correct = collect($value ?? [])->filter(fn ($option): bool => ! empty($option['is_correct']))->count();

                                    if ($correct !== 1) {
                                        $fail('Mark exactly one answer as correct.');
                                    }
                                }),
                        ]),
                ]),
        ]);
    }

    /**
     * The course chosen in the teacher panel's course switcher. Filament only
     * lets a teacher open courses they teach (Teacher::canAccessTenant).
     */
    public static function teacherCourseId(): int
    {
        return (int) (Filament::getTenant()?->getKey() ?? 0);
    }
}
