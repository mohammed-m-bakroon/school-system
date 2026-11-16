<?php

namespace App\Filament\Teacher\Resources\CourseMaterials\Pages;

use App\Filament\Forms\QuizForm;
use App\Filament\Teacher\Resources\CourseMaterials\CourseMaterialResource;
use App\Services\CourseMaterialService;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateCourseMaterial extends CreateRecord
{
    protected static string $resource = CourseMaterialResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $author = Filament::auth()->user();

        $data['author_type'] = $author?->getMorphClass();
        $data['author_id'] = $author?->getKey();
        $data['author_name'] = $author?->name;

        // A teacher always uploads to their own course.
        $data['course_id'] = QuizForm::teacherCourseId();

        return $data;
    }

    protected function afterCreate(): void
    {
        if (! ($this->data['announce'] ?? false)) {
            return;
        }

        $count = app(CourseMaterialService::class)->announce($this->record);

        Notification::make()->title("Posted to the course news and emailed to {$count} students.")->success()->send();
    }
}
