<?php

namespace App\Filament\Teacher\Resources\Lectures\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LectureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(160),
                Textarea::make('summary')->rows(4)->columnSpanFull(),
                FileUpload::make('photo')->image()->disk('public')->directory('lectures')->maxSize(2048),
                DateTimePicker::make('starts_at'),
            ]);
    }
}
