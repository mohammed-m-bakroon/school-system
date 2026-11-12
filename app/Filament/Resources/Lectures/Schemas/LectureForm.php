<?php

namespace App\Filament\Resources\Lectures\Schemas;

use Filament\Forms\Components\DateTimePicker;
use App\Filament\Forms\LectureVideoFields;
use App\Filament\Forms\PhotoUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LectureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_id')->relationship('course', 'title')->searchable()->preload()->required(),
                TextInput::make('title')->required()->maxLength(160),
                Textarea::make('summary')->rows(4)->columnSpanFull(),
                PhotoUpload::make('lectures'),
                DateTimePicker::make('starts_at'),
                LectureVideoFields::make(),
            ]);
    }
}
