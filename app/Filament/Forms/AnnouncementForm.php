<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema, bool $forTeacher): Schema
    {
        return $schema->components([
            Select::make('course_id')
                ->label('Send to')
                ->relationship('course', 'title')
                ->placeholder('The whole school')
                ->helperText('Leave empty to send it to every student.')
                ->searchable()
                ->preload()
                ->visible(! $forTeacher),
            TextInput::make('title')->required()->maxLength(160)->columnSpanFull(),
            Textarea::make('body')->label('Message')->required()->rows(6)->maxLength(5000)->columnSpanFull(),
            Toggle::make('send_email')
                ->label('Also email the students')
                ->default(true)
                ->dehydrated(false)
                ->visibleOn('create')
                ->columnSpanFull(),
        ]);
    }
}
