<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;

    /** A student an admin enters by hand is trusted; only self sign-ups must verify. */
    protected function afterCreate(): void
    {
        $this->record->markEmailAsVerified();
    }
}
