<?php

namespace App\Filament\Tables;

use App\Models\Quiz;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** Quiz list shared by the admin and teacher panels. */
class QuizzesTable
{
    public static function configure(Table $table, bool $forTeacher): Table
    {
        $submitted = fn (Builder $query) => $query->whereNotNull('submitted_at');

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with('lecture:id,title')
                ->withCount(['questions', 'attempts as results_count' => $submitted])
                ->withAvg(['attempts as average_percent' => $submitted], 'percent'))
            ->columns([
                TextColumn::make('title')->searchable()->description(fn (Quiz $record): ?string => $record->lecture?->title),
                TextColumn::make('course.title')->label('Course')->searchable()->sortable()->visible(! $forTeacher),
                TextColumn::make('questions_count')->label('Questions'),
                IconColumn::make('is_published')->label('Published')->boolean(),
                TextColumn::make('results_count')->label('Results'),
                TextColumn::make('average_percent')->label('Average')
                    ->formatStateUsing(fn ($state): string => $state === null ? '—' : round((float) $state).'%'),
                TextColumn::make('available_until')->label('Closes')->dateTime()->placeholder('Never')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
