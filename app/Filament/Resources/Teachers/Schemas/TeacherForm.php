<?php

namespace App\Filament\Resources\Teachers\Schemas;

use App\Enums\Gender;
use App\Filament\Forms\PhotoUpload;
use App\Models\Teacher;
use App\Rules\UniqueAccountEmail;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('courses')
                    ->label('Courses')
                    ->relationship('courses', 'title')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->helperText('A teacher can teach several courses. Without a course they cannot sign in to the teacher portal.'),
                TextInput::make('name')->required()->maxLength(120),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->rules(fn (?Teacher $record): array => [new UniqueAccountEmail($record?->email)]),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->formatStateUsing(fn (): ?string => null)
                    ->rules(fn (?string $state): array => filled($state) ? [Password::min(8)->letters()->mixedCase()->numbers()] : [])
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
                TextInput::make('phone')->tel()->maxLength(30),
                TextInput::make('address')->maxLength(255),
                TextInput::make('age')->numeric()->minValue(18)->maxValue(100),
                Select::make('gender')->options(Gender::class),
                Textarea::make('bio')->rows(4)->columnSpanFull(),
                PhotoUpload::make('teachers'),
                Toggle::make('is_active')->default(true),
            ]);
    }
}
