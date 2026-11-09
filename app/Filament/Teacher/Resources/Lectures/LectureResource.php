<?php

namespace App\Filament\Teacher\Resources\Lectures;

use App\Filament\Teacher\Resources\Lectures\Pages\CreateLecture;
use App\Filament\Teacher\Resources\Lectures\Pages\EditLecture;
use App\Filament\Teacher\Resources\Lectures\Pages\ListLectures;
use App\Filament\Teacher\Resources\Lectures\Schemas\LectureForm;
use App\Filament\Teacher\Resources\Lectures\Tables\LecturesTable;
use App\Models\Lecture;
use App\Models\Teacher;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class LectureResource extends Resource
{
    protected static ?string $model = Lecture::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return LectureForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LecturesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        /** @var Teacher|null $teacher */
        $teacher = Auth::guard('teacher')->user();

        return parent::getEloquentQuery()->forTeacher($teacher ?? new Teacher);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLectures::route('/'),
            'create' => CreateLecture::route('/create'),
            'edit' => EditLecture::route('/{record}/edit'),
        ];
    }
}
