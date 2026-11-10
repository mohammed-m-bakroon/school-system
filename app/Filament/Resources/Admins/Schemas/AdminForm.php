<?php

namespace App\Filament\Resources\Admins\Schemas;

use App\Enums\AdminRole;
use App\Enums\Gender;
use App\Models\Admin;
use App\Rules\UniqueAccountEmail;
use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminForm
{
    public static function configure(Schema $schema): Schema
    {
        $isSelf = fn (?Admin $record): bool => $record !== null && $record->is(Filament::auth()->user());

        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(120),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->rules(fn (?Admin $record): array => [new UniqueAccountEmail($record?->email)]),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->formatStateUsing(fn (): ?string => null)
                    ->rules(fn (?string $state): array => filled($state) ? [Password::min(8)->letters()->mixedCase()->numbers()] : [])
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
                Select::make('role')
                    ->options(AdminRole::class)
                    ->default(AdminRole::Staff)
                    ->required()
                    ->rules([Rule::enum(AdminRole::class)])
                    ->helperText(fn (?Admin $record): string => $isSelf($record)
                        ? 'You cannot change your own role.'
                        : 'Super admins can manage admin accounts. Staff manage everything else.')
                    // Disabled fields are not saved, so an admin cannot demote or promote themselves.
                    ->disabled($isSelf),
                TextInput::make('phone')->tel()->maxLength(30),
                TextInput::make('address')->maxLength(255),
                Select::make('gender')->options(Gender::class),
                FileUpload::make('photo')->image()->disk('public')->directory('admins')->maxSize(2048),
                Toggle::make('is_active')
                    ->default(true)
                    // An admin cannot deactivate their own account (disabled fields are not saved).
                    ->disabled($isSelf)
                    ->helperText(fn (?Admin $record): ?string => $isSelf($record)
                        ? 'You cannot deactivate your own account.'
                        : null),
                DateTimePicker::make('last_login_at')->disabled()->dehydrated(false),
            ]);
    }
}
