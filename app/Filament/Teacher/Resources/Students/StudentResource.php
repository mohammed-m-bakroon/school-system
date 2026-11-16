<?php

namespace App\Filament\Teacher\Resources\Students;

use App\Filament\Forms\QuizForm;
use App\Filament\Teacher\Resources\Students\Pages\ListStudents;
use App\Filament\Teacher\Resources\Students\Schemas\StudentForm;
use App\Filament\Teacher\Resources\Students\Tables\StudentsTable;
use App\Models\Student;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'My students';

    protected static ?string $recordTitleAttribute = 'name';

    /** Students belong to the selected course through their enrollment. */
    protected static ?string $tenantOwnershipRelationshipName = 'courses';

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
        $courseId = QuizForm::teacherCourseId();

        return parent::getEloquentQuery()
            ->whereHas('enrollments', fn (Builder $query) => $query->where('course_id', $courseId))
            // Only the certificate for this teacher's course.
            ->with(['certificates' => fn ($query) => $query->where('course_id', $courseId)])
            // Progress in this teacher's course only.
            ->withCount(['lectureProgress as completed_lectures_count' => fn (Builder $query) => $query
                ->whereNotNull('completed_at')
                ->whereHas('lecture', fn (Builder $lecture) => $lecture->where('course_id', $courseId))])
            ->withMax(['lectureProgress as last_activity_at' => fn (Builder $query) => $query
                ->whereHas('lecture', fn (Builder $lecture) => $lecture->where('course_id', $courseId))], 'updated_at');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudents::route('/'),
        ];
    }
}
