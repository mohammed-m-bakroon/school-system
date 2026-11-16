<?php

namespace App\Filament\Tables;

use App\Models\CourseMaterial;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CourseMaterialsTable
{
    public static function configure(Table $table, bool $forTeacher): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->description(fn (CourseMaterial $record): string => $record->file_name.' · '.Number::fileSize($record->size)),
                TextColumn::make('course.title')->label('Course')->visible(! $forTeacher)->sortable(),
                TextColumn::make('lecture.title')->label('Lecture')->placeholder('Whole course')->sortable(),
                TextColumn::make('author_name')->label('By')->placeholder('—')->toggleable(),
                TextColumn::make('created_at')->label('Added')->since()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('course')->relationship('course', 'title')->visible(! $forTeacher),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Download')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->action(fn (CourseMaterial $record): StreamedResponse => Storage::disk(CourseMaterial::DISK)
                        ->download($record->file_path, $record->file_name)),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
