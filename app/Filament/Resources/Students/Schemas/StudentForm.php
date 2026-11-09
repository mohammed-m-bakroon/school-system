<?php

namespace App\Filament\Resources\Students\Schemas;

use App\Enums\Gender;
use App\Models\Student;
use App\Rules\UniqueAccountEmail;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(120),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->rules(fn (?Student $record): array => [new UniqueAccountEmail($record?->email)]),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->formatStateUsing(fn (): ?string => null)
                    ->rules(fn (?string $state): array => filled($state) ? [Password::min(8)->letters()->mixedCase()->numbers()] : [])
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
                TextInput::make('phone')->tel()->maxLength(30),
                TextInput::make('address')->maxLength(255),
                TextInput::make('age')->numeric()->minValue(5)->maxValue(100),
                Select::make('gender')->options(Gender::class),
                FileUpload::make('photo')->image()->disk('public')->directory('students')->maxSize(2048),
                Select::make('courses')
                    ->relationship('courses', 'title')
                    ->multiple()
                    ->preload()
                    ->searchable(),
            ]);
    }
}
