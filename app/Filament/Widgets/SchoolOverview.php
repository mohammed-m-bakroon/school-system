<?php

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Models\Contact;
use App\Models\Payment;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolOverview extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected function getStats(): array
    {
        return [
            Stat::make('Students', (string) Student::query()->count()),
            Stat::make('Teachers', (string) Teacher::query()->count()),
            Stat::make('Active courses', (string) Course::query()->where('status', 'active')->count()),
            Stat::make('Unread messages', (string) Contact::query()->whereNull('read_at')->count()),
            Stat::make('Payments to review', (string) Payment::query()->where('status', PaymentStatus::Pending)->count()),
            Stat::make('Revenue this month', '$'.number_format((int) Payment::query()
                ->where('status', PaymentStatus::Approved)
                ->where('reviewed_at', '>=', now()->startOfMonth())
                ->sum('amount'))),
        ];
    }
}
