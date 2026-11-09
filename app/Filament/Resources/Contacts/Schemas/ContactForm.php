<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_id')->relationship('course', 'title')->disabled()->dehydrated(false),
                TextInput::make('name')->disabled()->dehydrated(false),
                TextInput::make('email')->label('Email address')->disabled()->dehydrated(false),
                Textarea::make('message')->disabled()->dehydrated(false)->columnSpanFull(),
                DateTimePicker::make('read_at'),
            ]);
    }
}
