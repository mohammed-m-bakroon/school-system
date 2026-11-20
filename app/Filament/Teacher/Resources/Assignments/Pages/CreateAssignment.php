<?php

namespace App\Filament\Teacher\Resources\Assignments\Pages;

use App\Filament\Forms\QuizForm;
use App\Filament\Teacher\Resources\Assignments\AssignmentResource;
use App\Services\AssignmentService;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateAssignment extends CreateRecord
{
    protected static string $resource = AssignmentResource::class;

    /** A teacher always sets homework in the course selected in the panel. */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['course_id'] = QuizForm::teacherCourseId();
        $data['teacher_id'] = Filament::auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        if (! ($this->data['announce'] ?? false) || ! $this->record->is_published) {
            return;
        }

        $count = app(AssignmentService::class)->announce($this->record);

        Notification::make()->title("Posted to the course news and emailed to {$count} students.")->success()->send();
    }
}
