<?php

namespace App\Filament\Teacher\Resources\Lectures\Pages;

use App\Filament\Teacher\Resources\Lectures\LectureResource;
use App\Services\Contracts\LectureServiceInterface;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreateLecture extends CreateRecord
{
    protected static string $resource = LectureResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(LectureServiceInterface::class)->createForTeacher(
            Auth::guard('teacher')->user(),
            Filament::getTenant(),
            $data,
        );
    }
}
