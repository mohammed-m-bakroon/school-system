<?php

namespace App\Filament\Forms;

use App\Models\CourseMaterial;
use App\Models\Lecture;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class CourseMaterialForm
{
    public static function configure(Schema $schema, bool $forTeacher): Schema
    {
        $maxMb = (int) floor(CourseMaterial::maxKilobytes() / 1024);

        return $schema->components([
            Select::make('course_id')
                ->label('Course')
                ->relationship('course', 'title')
                ->searchable()
                ->preload()
                ->required()
                ->live()
                ->afterStateUpdated(fn (Set $set) => $set('lecture_id', null))
                ->visible(! $forTeacher),

            TextInput::make('title')
                ->required()
                ->maxLength(160)
                ->placeholder('e.g. Course book, Week 3 slides, Homework sheet'),

            Select::make('lecture_id')
                ->label('Lecture')
                ->placeholder('Whole course (book, syllabus…)')
                ->helperText('Leave empty for a file of the whole course, like the course book.')
                ->options(fn (Get $get): array => Lecture::query()
                    ->where('course_id', $forTeacher ? QuizForm::teacherCourseId() : ($get('course_id') ?? 0))
                    ->orderBy('starts_at')
                    ->orderBy('title')
                    ->pluck('title', 'id')
                    ->all())
                ->searchable(),

            FileUpload::make('file_path')
                ->label('File')
                ->disk(CourseMaterial::DISK)
                ->directory('course-materials')
                ->visibility('private')
                ->storeFileNamesIn('file_name')
                ->acceptedFileTypes(CourseMaterial::ACCEPTED_TYPES)
                ->maxSize(CourseMaterial::maxKilobytes())
                ->helperText("PDF, Word, PowerPoint, Excel, images, audio or ZIP, up to {$maxMb} MB. Only students enrolled in the course can open it.")
                ->downloadable()
                ->required()
                ->columnSpanFull(),

            Textarea::make('description')
                ->label('Note for students (optional)')
                ->rows(3)
                ->maxLength(1000)
                ->columnSpanFull(),

            Toggle::make('announce')
                ->label('Tell the students: post it to the course news and email them')
                ->default(true)
                ->dehydrated(false)
                ->visibleOn('create')
                ->columnSpanFull(),
        ]);
    }
}
