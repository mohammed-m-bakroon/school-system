<?php

namespace App\Filament\Resources\Announcements\Pages;

use App\Filament\Resources\Announcements\AnnouncementResource;
use App\Services\AnnouncementService;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateAnnouncement extends CreateRecord
{
    protected static string $resource = AnnouncementResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $author = Filament::auth()->user();

        $data['author_type'] = $author?->getMorphClass();
        $data['author_id'] = $author?->getKey();
        $data['author_name'] = $author?->name;

        return $data;
    }

    protected function afterCreate(): void
    {
        if (! ($this->data['send_email'] ?? false)) {
            return;
        }

        $count = app(AnnouncementService::class)->email($this->record);

        Notification::make()->title("Emailed to {$count} students.")->success()->send();
    }
}
