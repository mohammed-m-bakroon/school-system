<?php

namespace App\Filament\Tables;

use App\Models\Announcement;
use App\Services\AnnouncementService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AnnouncementsTable
{
    public static function configure(Table $table, bool $forTeacher): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->description(fn (Announcement $record): string => str($record->body)->limit(80)->toString()),
                TextColumn::make('course.title')->label('Sent to')->placeholder('Whole school')->visible(! $forTeacher),
                TextColumn::make('author_name')->label('By')->placeholder('—'),
                TextColumn::make('emailed_at')->label('Emailed')->since()->placeholder('Not emailed'),
                TextColumn::make('created_at')->label('Posted')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('email')
                    ->label('Email students')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->color('gray')
                    ->visible(fn (Announcement $record): bool => $record->emailed_at === null)
                    ->requiresConfirmation()
                    ->action(function (Announcement $record): void {
                        $count = app(AnnouncementService::class)->email($record);
                        Notification::make()->title("Emailed to {$count} students.")->success()->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
