<?php

namespace App\Filament\Teacher\Resources\Assignments;

use App\Filament\Forms\QuizForm;
use App\Filament\Teacher\Resources\Assignments\Pages\CreateAssignment;
use App\Filament\Teacher\Resources\Assignments\Pages\EditAssignment;
use App\Filament\Teacher\Resources\Assignments\Pages\ListAssignments;
use App\Filament\Teacher\Resources\Assignments\RelationManagers\SubmissionsRelationManager;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Lecture;
use App\Models\Teacher;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/** Homework: the teacher sets it, students upload their work, the teacher grades it. */
class AssignmentResource extends Resource
{
    protected static ?string $model = Assignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Assignment')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('title')
                        ->required()
                        ->maxLength(160)
                        ->placeholder('e.g. Homework 3: exercises 1 to 10')
                        ->columnSpanFull(),
                    Textarea::make('instructions')
                        ->label('Instructions for students')
                        ->rows(4)
                        ->maxLength(5000)
                        ->columnSpanFull(),
                    Select::make('lecture_id')
                        ->label('Lecture')
                        ->placeholder('Whole course')
                        ->options(fn (): array => Lecture::query()
                            ->where('course_id', QuizForm::teacherCourseId())
                            ->orderBy('starts_at')
                            ->orderBy('title')
                            ->pluck('title', 'id')
                            ->all())
                        ->searchable(),
                    DateTimePicker::make('due_at')
                        ->label('Due')
                        ->seconds(false)
                        ->placeholder('No due date'),
                    TextInput::make('max_score')
                        ->label('Out of')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->maxValue(1000)
                        ->default(100)
                        ->required()
                        ->suffix('points'),
                    Toggle::make('allow_late')
                        ->label('Accept late work')
                        ->helperText('Work sent after the due date is marked as late.')
                        ->inline(false),
                    FileUpload::make('attachment_path')
                        ->label('Worksheet (optional)')
                        ->disk(Assignment::DISK)
                        ->directory('assignment-files')
                        ->visibility('private')
                        ->storeFileNamesIn('attachment_name')
                        ->acceptedFileTypes(Assignment::ATTACHMENT_TYPES)
                        ->maxSize(20 * 1024)
                        ->helperText('PDF, Word or an image, up to 20 MB. Only students in the course can open it.')
                        ->downloadable()
                        ->columnSpanFull(),
                    Toggle::make('is_published')
                        ->label('Published')
                        ->helperText('Students see the assignment only when it is published.')
                        ->default(true),
                    Toggle::make('announce')
                        ->label('Tell the students: post it to the course news and email them')
                        ->default(true)
                        ->dehydrated(false)
                        ->visibleOn('create'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with('lecture:id,title')
                ->withCount([
                    'submissions',
                    'submissions as ungraded_count' => fn (Builder $query) => $query->whereNull('graded_at'),
                ]))
            ->columns([
                TextColumn::make('title')->searchable()->description(fn (Assignment $record): ?string => $record->lecture?->title),
                TextColumn::make('due_at')->label('Due')->dateTime()->placeholder('No due date')->sortable(),
                TextColumn::make('submissions_count')->label('Submitted'),
                TextColumn::make('ungraded_count')
                    ->label('To grade')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'warning' : 'gray'),
                IconColumn::make('is_published')->label('Published')->boolean(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()->label('Open'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            SubmissionsRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        /** @var Teacher|null $teacher */
        $teacher = Auth::guard('teacher')->user();

        return parent::getEloquentQuery()->forTeacher($teacher ?? new Teacher);
    }

    /** Work waiting to be graded in the selected course. */
    public static function getNavigationBadge(): ?string
    {
        $count = AssignmentSubmission::query()
            ->whereNull('graded_at')
            ->whereHas('assignment', fn (Builder $query) => $query->where('course_id', QuizForm::teacherCourseId()))
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssignments::route('/'),
            'create' => CreateAssignment::route('/create'),
            'edit' => EditAssignment::route('/{record}/edit'),
        ];
    }
}
