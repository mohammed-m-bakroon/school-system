<?php

namespace App\Filament\Teacher\Resources\Students;

use App\Filament\Teacher\Resources\Students\Pages\ListStudents;
use App\Filament\Teacher\Resources\Students\Schemas\StudentForm;
use App\Filament\Teacher\Resources\Students\Tables\StudentsTable;
use App\Models\Student;
use App\Models\Teacher;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'My students';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return StudentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        /** @var Teacher|null $teacher */
        $teacher = Auth::guard('teacher')->user();

        return parent::getEloquentQuery()->whereHas(
            'enrollments',
            fn (Builder $query) => $query->where('course_id', $teacher?->course_id ?? 0),
        );
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudents::route('/'),
        ];
    }
}
