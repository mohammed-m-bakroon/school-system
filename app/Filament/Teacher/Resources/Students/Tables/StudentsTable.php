<?php

namespace App\Filament\Teacher\Resources\Students\Tables;

use App\Models\Lecture;
use App\Models\Teacher;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        /** @var Teacher|null $teacher */
        $teacher = Auth::guard('teacher')->user();
        $total = Lecture::query()->where('course_id', $teacher?->course_id ?? 0)->count();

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
                TextColumn::make('age')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('gender')->badge()->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}
