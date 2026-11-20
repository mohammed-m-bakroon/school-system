<?php

namespace App\Filament\Teacher\Pages;

use App\Models\Course;
use App\Services\GradebookService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * One row per student of the selected course: lectures completed, quiz and
 * assignment results, last activity and certificate. Exports to Excel (CSV).
 */
class Gradebook extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.teacher.pages.gradebook';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Results';

    protected static ?string $title = 'Course results';

    protected static ?string $slug = 'results';

    protected static ?int $navigationSort = 2;

    private ?Collection $rows = null;

    public function course(): ?Course
    {
        $tenant = Filament::getTenant();

        return $tenant instanceof Course ? $tenant : null;
    }

    /** @return Collection<int, array<string, mixed>> */
    private function rows(): Collection
    {
        $course = $this->course();

        return $this->rows ??= $course ? app(GradebookService::class)->forCourse($course) : collect();
    }

    public function table(Table $table): Table
    {
        $gradebook = app(GradebookService::class);

        return $table
            ->records(function (?string $search, ?string $sortColumn, ?string $sortDirection, ?array $filters) use ($gradebook): Collection {
                $flag = $filters['status']['value'] ?? null;

                return $this->rows()
                    ->when(filled($search), fn (Collection $rows) => $rows->filter(fn (array $row): bool => Str::contains(
                        Str::lower($row['name'].' '.$row['email']),
                        Str::lower((string) $search),
                    )))
                    ->when(filled($flag), fn (Collection $rows) => $rows->filter(
                        fn (array $row): bool => in_array($flag, $gradebook->flags($row), true),
                    ))
                    ->when($sortColumn, fn (Collection $rows) => $rows->sortBy(
                        fn (array $row) => $row[$sortColumn] ?? -1,
                        SORT_REGULAR,
                        $sortDirection === 'desc',
                    ))
                    ->mapWithKeys(fn (array $row): array => [$row['student_id'] => $row]);
            })
            ->columns([
                TextColumn::make('name')
                    ->label('Student')
                    ->searchable()
                    ->sortable()
                    ->description(fn (array $record): string => $record['email']),
                TextColumn::make('progress_percent')
                    ->label('Lectures')
                    ->sortable()
                    ->badge()
                    ->formatStateUsing(fn (array $record): string => $record['lectures_total'] === 0
                        ? 'No lectures yet'
                        : "{$record['lectures_completed']} / {$record['lectures_total']} ({$record['progress_percent']}%)")
                    ->color(fn (array $record): string => match (true) {
                        $record['lectures_total'] === 0 => 'gray',
                        $record['progress_percent'] >= 100 => 'success',
                        $record['progress_percent'] >= 50 => 'info',
                        $record['progress_percent'] < GradebookService::BEHIND_BELOW_PERCENT => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('quiz_average')
                    ->label('Quizzes')
                    ->sortable()
                    ->placeholder('—')
                    ->formatStateUsing(fn (array $record): string => "{$record['quiz_average']}%")
                    ->description(fn (array $record): string => $record['quizzes_total'] === 0
                        ? 'No quizzes'
                        : "{$record['quizzes_taken']} of {$record['quizzes_total']} taken, {$record['quizzes_passed']} passed"),
                TextColumn::make('assignment_average')
                    ->label('Assignments')
                    ->sortable()
                    ->placeholder('—')
                    ->formatStateUsing(fn (array $record): string => "{$record['assignment_average']}%")
                    ->description(fn (array $record): string => $record['assignments_total'] === 0
                        ? 'No assignments'
                        : "{$record['assignments_sent']} of {$record['assignments_total']} sent, {$record['assignments_graded']} graded"),
                TextColumn::make('last_active_at')
                    ->label('Last active')
                    ->sortable()
                    ->placeholder('Never')
                    ->formatStateUsing(fn (?string $state): string => $state ? Carbon::parse($state)->diffForHumans() : 'Never'),
                TextColumn::make('certificate_at')
                    ->label('Certificate')
                    ->placeholder('Not given')
                    ->formatStateUsing(fn (?string $state): string => $state ? Carbon::parse($state)->toFormattedDateString() : 'Not given'),
            ])
            ->defaultSort('name')
            ->filters([
                SelectFilter::make('status')
                    ->label('Show')
                    ->placeholder('All students')
                    ->options([
                        'behind' => 'Behind (under '.GradebookService::BEHIND_BELOW_PERCENT.'% of lectures)',
                        'inactive' => 'Not active for '.GradebookService::INACTIVE_AFTER_DAYS.' days',
                    ]),
            ])
            ->emptyStateHeading('No students in this course yet')
            ->paginated([25, 50, 100]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Export to Excel')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(function (): StreamedResponse {
                    $course = $this->course();
                    abort_unless($course !== null, 404);

                    $csv = app(GradebookService::class)->csv($course);
                    $name = Str::slug($course->title) ?: 'course';

                    return response()->streamDownload(
                        fn () => print ($csv),
                        "results-{$name}-".now()->format('Y-m-d').'.csv',
                        ['Content-Type' => 'text/csv; charset=UTF-8'],
                    );
                }),
        ];
    }
}
