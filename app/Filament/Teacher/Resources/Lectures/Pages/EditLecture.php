<?php

namespace App\Filament\Teacher\Resources\Lectures\Pages;

use App\Filament\Teacher\Resources\Lectures\LectureResource;
use App\Services\Contracts\LectureServiceInterface;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EditLecture extends EditRecord
{
    protected static string $resource = LectureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(LectureServiceInterface::class)->updateForTeacher(
            Auth::guard('teacher')->user(),
            $record,
            $data,
        );
    }
}
