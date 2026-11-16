<?php

namespace App\Filament\Resources\CourseMaterials;

use App\Filament\Forms\CourseMaterialForm;
use App\Filament\Resources\CourseMaterials\Pages\CreateCourseMaterial;
use App\Filament\Resources\CourseMaterials\Pages\EditCourseMaterial;
use App\Filament\Resources\CourseMaterials\Pages\ListCourseMaterials;
use App\Filament\Tables\CourseMaterialsTable;
use App\Models\CourseMaterial;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** Files shared with the students of a course: the book, lecture slides, worksheets. */
class CourseMaterialResource extends Resource
{
    protected static ?string $model = CourseMaterial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperClip;

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    protected static ?string $navigationLabel = 'Course files';

    protected static ?string $modelLabel = 'course file';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CourseMaterialForm::configure($schema, forTeacher: false);
    }

    public static function table(Table $table): Table
    {
        return CourseMaterialsTable::configure($table, forTeacher: false);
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
