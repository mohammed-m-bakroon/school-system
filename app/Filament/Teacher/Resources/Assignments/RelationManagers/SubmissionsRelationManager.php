<?php

namespace App\Filament\Teacher\Resources\Assignments\RelationManagers;

use App\Exceptions\SchoolException;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Teacher;
use App\Services\AssignmentService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Students' work for one assignment, with download and grading. */
class SubmissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'submissions';

    protected static ?string $title = 'Students\' work';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        /** @var Assignment $assignment */
        $assignment = $this->getOwnerRecord();
        $enrolled = $assignment->course?->students()->count() ?? 0;

        return $table
            ->recordTitleAttribute('file_name')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('student'))
            ->description(fn (): string => "{$assignment->submissions()->count()} of {$enrolled} students have sent their work.")
            ->columns([
                TextColumn::make('student.name')
                    ->label('Student')
                    ->searchable()
                    ->description(fn (AssignmentSubmission $record): string => (string) $record->student?->email),
                TextColumn::make('submitted_at')
                    ->label('Sent')
                    ->dateTime()
                    ->sortable()
                    ->description(fn (AssignmentSubmission $record): string => $record->file_name.' · '.Number::fileSize($record->size)),
                IconColumn::make('is_late')
                    ->label('Late')
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedClock)
                    ->trueColor('warning')
                    ->falseIcon(Heroicon::OutlinedCheck)
                    ->falseColor('gray'),
                TextColumn::make('score')
                    ->label('Grade')
                    ->formatStateUsing(fn (?int $state): string => "{$state} / {$assignment->max_score}")
                    ->placeholder('Not graded')
                    ->sortable(),
                TextColumn::make('note')->label('Student note')->limit(60)->placeholder('—')->toggleable(),
            ])
            ->defaultSort('submitted_at', 'desc')
            ->filters([
                TernaryFilter::make('graded')
                    ->label('Graded')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('graded_at'),
                        false: fn (Builder $query) => $query->whereNull('graded_at'),
                    ),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Download')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->authorize('view')
                    ->action(fn (AssignmentSubmission $record): StreamedResponse => Storage::disk(Assignment::DISK)
                        ->download($record->file_path, $record->file_name)),
                Action::make('grade')
                    ->label(fn (AssignmentSubmission $record): string => $record->isGraded() ? 'Change grade' : 'Grade')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->authorize('update')
                    ->modalHeading(fn (AssignmentSubmission $record): string => 'Grade: '.$record->student?->name)
                    ->modalDescription('The student is emailed the grade and your feedback.')
                    ->fillForm(fn (AssignmentSubmission $record): array => [
                        'score' => $record->score,
                        'feedback' => $record->feedback,
                    ])
                    ->schema([
                        TextInput::make('score')
                            ->label('Score')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue($assignment->max_score)
                            ->suffix("/ {$assignment->max_score}")
                            ->required(),
                        Textarea::make('feedback')
                            ->label('Feedback for the student')
                            ->rows(4)
                            ->maxLength(3000),
                    ])
                    ->action(function (AssignmentSubmission $record, array $data): void {
                        /** @var Teacher|null $teacher */
                        $teacher = Filament::auth()->user();

                        try {
                            app(AssignmentService::class)->grade($record, (int) $data['score'], $data['feedback'] ?? null, $teacher);
                        } catch (SchoolException $exception) {
                            Notification::make()->title($exception->getMessage())->danger()->send();

                            return;
                        }

                        Notification::make()->title('Grade saved and sent to the student.')->success()->send();
                    }),
                Action::make('reopen')
                    ->label('Let them send again')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->color('gray')
                    ->authorize('update')
                    ->visible(fn (AssignmentSubmission $record): bool => $record->isGraded())
                    ->requiresConfirmation()
                    ->modalDescription('The grade is removed so the student can upload new work. Their current file stays until they replace it. If the due date has passed, also turn on "Accept late work".')
                    ->action(fn (AssignmentSubmission $record) => app(AssignmentService::class)->reopen($record)),
            ]);
    }
}
