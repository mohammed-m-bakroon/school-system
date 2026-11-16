<?php

namespace App\Filament\Teacher\Resources\Students\Tables;

use App\Exceptions\SchoolException;
use App\Filament\Forms\QuizForm;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\CertificateService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        /** @var Teacher|null $teacher */
        $teacher = Auth::guard('teacher')->user();
        $course = Filament::getTenant();
        $courseId = QuizForm::teacherCourseId();
        $total = Lecture::query()->where('course_id', $courseId)->count();

        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->label('Email address')->searchable(),
                TextColumn::make('completed_lectures_count')
                    ->label('Progress')
                    ->sortable()
                    ->formatStateUsing(fn (?int $state): string => $total === 0
                        ? 'No lectures yet'
                        : sprintf('%d / %d lectures (%d%%)', $state ?? 0, $total, round(($state ?? 0) / $total * 100)))
                    ->badge()
                    ->color(fn (?int $state): string => match (true) {
                        $total === 0 => 'gray',
                        ($state ?? 0) >= $total => 'success',
                        ($state ?? 0) / $total >= 0.5 => 'info',
                        default => 'warning',
                    }),
                TextColumn::make('last_activity_at')->label('Last activity')->since()->placeholder('Never')->sortable(),
                // The relation is loaded for this teacher's course only (see StudentResource).
                TextColumn::make('certificates.issued_at')
                    ->label('Certificate')
                    ->date()
                    ->placeholder('Not given'),
                TextColumn::make('age')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('gender')->badge()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('certificate')
                    ->label('Certificate')
                    ->trueLabel('Given')
                    ->falseLabel('Not given')
                    ->queries(
                        true: fn (Builder $query) => $query->whereHas('certificates', fn (Builder $c) => $c->where('course_id', $courseId)),
                        false: fn (Builder $query) => $query->whereDoesntHave('certificates', fn (Builder $c) => $c->where('course_id', $courseId)),
                    ),
            ])
            ->recordActions([
                Action::make('giveCertificate')
                    ->label('Give certificate')
                    ->icon(Heroicon::OutlinedAcademicCap)
                    ->color('success')
                    ->visible(fn (Student $record): bool => $record->certificates->isEmpty())
                    ->requiresConfirmation()
                    ->modalHeading(fn (Student $record): string => "Give {$record->name} a certificate?")
                    ->modalDescription(fn (Student $record): string => sprintf(
                        '%s has completed %d of %d lectures in %s. They will be emailed a link to their certificate of completion.',
                        $record->name,
                        $record->completed_lectures_count ?? 0,
                        $total,
                        $course?->title ?? 'this course',
                    ))
                    ->modalSubmitActionLabel('Give certificate')
                    ->action(function (Student $record) use ($teacher, $course): void {
                        self::run(
                            fn () => app(CertificateService::class)->issue($record, $course, $teacher),
                            'Certificate given. The student was emailed the link.',
                        );
                    }),

                Action::make('viewCertificate')
                    ->label('View certificate')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->visible(fn (Student $record): bool => $record->certificates->isNotEmpty())
                    ->url(fn (Student $record): ?string => $record->certificates->first()?->url(), shouldOpenInNewTab: true),

                Action::make('revokeCertificate')
                    ->label('Take back')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->visible(fn (Student $record): bool => $record->certificates->isNotEmpty())
                    ->requiresConfirmation()
                    ->modalHeading(fn (Student $record): string => "Take back {$record->name}'s certificate?")
                    ->modalDescription('The certificate link will stop working. You can give a new certificate later; it will get a new number.')
                    ->modalSubmitActionLabel('Take back')
                    ->action(function (Student $record) use ($teacher): void {
                        self::run(
                            fn () => app(CertificateService::class)->revoke($record->certificates->first(), $teacher),
                            'Certificate taken back.',
                        );
                    }),
            ]);
    }

    private static function run(callable $callback, string $success): void
    {
        try {
            $callback();
            Notification::make()->title($success)->success()->send();
        } catch (SchoolException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();
        }
    }
}
