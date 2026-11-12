<?php

namespace App\Filament\Teacher\Resources\Announcements;

use App\Filament\Forms\AnnouncementForm;
use App\Filament\Tables\AnnouncementsTable;
use App\Filament\Teacher\Resources\Announcements\Pages\CreateAnnouncement;
use App\Filament\Teacher\Resources\Announcements\Pages\EditAnnouncement;
use App\Filament\Teacher\Resources\Announcements\Pages\ListAnnouncements;
use App\Models\Announcement;
use App\Models\Teacher;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return AnnouncementForm::configure($schema, forTeacher: true);
    }

    public static function table(Table $table): Table
    {
        return AnnouncementsTable::configure($table, forTeacher: true);
    }

    public static function getEloquentQuery(): Builder
    {
        /** @var Teacher|null $teacher */
        $teacher = Auth::guard('teacher')->user();

        return parent::getEloquentQuery()->forTeacher($teacher ?? new Teacher);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnouncements::route('/'),
            'create' => CreateAnnouncement::route('/create'),
            'edit' => EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
