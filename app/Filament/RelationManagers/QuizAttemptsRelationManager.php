<?php

namespace App\Filament\RelationManagers;

use App\Models\QuizAttempt;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

/** Results of a quiz, for the quiz's edit page in both panels. */
class QuizAttemptsRelationManager extends RelationManager
{
    protected static string $relationship = 'attempts';

    protected static ?string $title = 'Results';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->modifyQueryUsing(fn ($query) => $query->with('student'))
            ->columns([
                TextColumn::make('student.name')->label('Student')->searchable()->description(fn (QuizAttempt $record): string => (string) $record->student?->email),
                TextColumn::make('percent')->label('Score')->suffix('%')->sortable()->placeholder('In progress')
                    ->description(fn (QuizAttempt $record): ?string => $record->isSubmitted() ? "{$record->score} / {$record->max_score} points" : null),
                IconColumn::make('passed')->boolean()->placeholder('—'),
                TextColumn::make('started_at')->dateTime()->sortable(),
                TextColumn::make('submitted_at')->dateTime()->sortable()->placeholder('Not submitted'),
            ])
            ->defaultSort('submitted_at', 'desc')
            ->filters([
                TernaryFilter::make('passed'),
            ])
            ->recordActions([
                DeleteAction::make()
                    ->label('Allow retake')
                    ->modalHeading('Delete this attempt?')
                    ->modalDescription('The student gets this attempt back and can take the quiz again.'),
            ]);
    }
}
