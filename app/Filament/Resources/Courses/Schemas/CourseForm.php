<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Enums\CourseStatus;
use Filament\Forms\Components\FileUpload;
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
                FileUpload::make('photo')->image()->disk('public')->directory('courses')->maxSize(2048),
                TextInput::make('price')->required()->numeric()->minValue(0)->default(0)->prefix('$'),
                Select::make('status')->options(CourseStatus::class)->default(CourseStatus::Soon)->required(),
            ]);
    }
}
