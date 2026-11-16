<?php

namespace App\Filament\Teacher\Resources\CourseMaterials;

use App\Filament\Forms\CourseMaterialForm;
use App\Filament\Tables\CourseMaterialsTable;
use App\Filament\Teacher\Resources\CourseMaterials\Pages\CreateCourseMaterial;
use App\Filament\Teacher\Resources\CourseMaterials\Pages\EditCourseMaterial;
use App\Filament\Teacher\Resources\CourseMaterials\Pages\ListCourseMaterials;
use App\Models\CourseMaterial;
use App\Models\Teacher;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/** Files shared with the students of a course: the book, lecture slides, worksheets. */
class CourseMaterialResource extends Resource
{
    protected static ?string $model = CourseMaterial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperClip;

    protected static ?string $navigationLabel = 'Course files';

    protected static ?string $modelLabel = 'course file';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CourseMaterialForm::configure($schema, forTeacher: true);
    }

    public static function table(Table $table): Table
    {
        return CourseMaterialsTable::configure($table, forTeacher: true);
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
            'index' => ListCourseMaterials::route('/'),
            'create' => CreateCourseMaterial::route('/create'),
            'edit' => EditCourseMaterial::route('/{record}/edit'),
        ];
    }
}
