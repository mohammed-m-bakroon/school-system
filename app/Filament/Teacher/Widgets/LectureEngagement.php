<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Lecture;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/** How far students got in each lecture of the teacher's course. */
class LectureEngagement extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        // The course chosen in the panel's course switcher.
        $courseId = (int) (Filament::getTenant()?->getKey() ?? 0);
        // Only students still enrolled count.
        $enrolled = fn (Builder $query) => $query->whereHas(
            'student.enrollments',
            fn (Builder $enrollment) => $enrollment->where('course_id', $courseId),
        );

        return $table
            ->heading('Lecture engagement')
            ->description('How many of your students started and finished each lecture, and how much of the video they watched on average.')
            ->query(
                Lecture::query()
                    ->where('course_id', $courseId)
                    ->withCount([
                        'progress as started_count' => fn (Builder $query) => $enrolled($query)->whereNotNull('started_at'),
                        'progress as completed_count' => fn (Builder $query) => $enrolled($query)->whereNotNull('completed_at'),
                    ])
                    ->withAvg(['progress as average_watched' => fn (Builder $query) => $enrolled($query)->whereNotNull('last_watched_at')], 'watched_percent')
            )
            ->defaultSort('starts_at')
            ->columns([
                TextColumn::make('title')->searchable()->wrap(),
                TextColumn::make('starts_at')->label('Date')->date()->sortable()->placeholder('—'),
                TextColumn::make('started_count')->label('Started')->numeric()->sortable(),
                TextColumn::make('completed_count')->label('Completed')->numeric()->sortable(),
                TextColumn::make('average_watched')
                    ->label('Average watched')
                    ->sortable()
                    ->placeholder('—')
                    ->formatStateUsing(fn ($state): string => round((float) $state).'%')
                    ->badge()
                    ->color(fn ($state): string => match (true) {
                        (float) $state >= 80 => 'success',
                        (float) $state >= 40 => 'info',
                        default => 'warning',
                    }),
            ]);
    }
}
