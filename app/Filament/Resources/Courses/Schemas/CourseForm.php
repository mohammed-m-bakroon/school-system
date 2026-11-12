<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Enums\CourseStatus;
use App\Filament\Forms\PhotoUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(160),
                Textarea::make('summary')->rows(4)->columnSpanFull(),
                PhotoUpload::make('courses'),
                TextInput::make('price')->required()->numeric()->minValue(0)->default(0)->prefix('$'),
                Select::make('status')->options(CourseStatus::class)->default(CourseStatus::Soon)->required(),
            ]);
    }
}
