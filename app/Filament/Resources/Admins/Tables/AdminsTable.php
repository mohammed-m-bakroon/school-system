<?php

namespace App\Filament\Resources\Admins\Tables;

use App\Enums\AdminRole;
use App\Filament\Actions\ResetTwoFactorAction;
use App\Models\Admin;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdminsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('role')
                    ->badge()
                    ->color(fn (AdminRole $state): string => $state === AdminRole::SuperAdmin ? 'danger' : 'gray')
                    ->sortable(),
                IconColumn::make('two_factor')
                    ->label('Two-factor')
                    ->state(fn (Admin $record): bool => $record->hasTwoFactorEnabled())
                    ->boolean(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('address')
                    ->searchable(),
                TextColumn::make('gender')
                    ->badge()
                    ->searchable(),
                TextColumn::make('photo')
                    ->searchable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('last_login_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')->options(AdminRole::class),
            ])
            ->recordActions([
                EditAction::make(),
                ResetTwoFactorAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Check AdminPolicy::delete per record, so an admin cannot bulk-delete themselves.
                    DeleteBulkAction::make()->authorizeIndividualRecords('delete'),
                ]),
            ]);
    }
}
