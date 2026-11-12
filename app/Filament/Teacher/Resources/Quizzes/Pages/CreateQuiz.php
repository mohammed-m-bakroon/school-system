<?php

namespace App\Filament\Teacher\Resources\Quizzes\Pages;

use App\Filament\Forms\QuizForm;
use App\Filament\Teacher\Resources\Quizzes\QuizResource;
use Filament\Resources\Pages\CreateRecord;

class CreateQuiz extends CreateRecord
{
    protected static string $resource = QuizResource::class;

    /** A teacher always creates quizzes in their own course. */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['course_id'] = QuizForm::teacherCourseId();

        return $data;
    }
}
