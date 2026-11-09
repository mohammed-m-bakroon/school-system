<?php

namespace App\Filament\Teacher\Resources\Students\Schemas;

use App\Enums\Gender;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                TextInput::make('address')
                    ->default(null),
                TextInput::make('age')
                    ->numeric()
                    ->default(null),
                Select::make('gender')
                    ->options(Gender::class)
                    ->default(null),
                TextInput::make('photo')
                    ->default(null),
            ]);
    }
}
