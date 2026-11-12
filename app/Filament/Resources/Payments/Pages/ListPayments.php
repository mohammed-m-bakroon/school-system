<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Admin;
use App\Models\Course;
use App\Models\PaymentMethod;
use App\Models\Student;
use App\Services\PaymentService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // For money received in person (e.g. cash at the office): the
            // student is enrolled straight away, and the payment is on record.
            Action::make('recordPayment')
                ->label('Record payment received')
                ->icon(Heroicon::OutlinedPlusCircle)
                ->schema([
                    Select::make('student_id')
                        ->label('Student')
                        ->options(fn (): array => Student::query()->orderBy('name')->get()
                            ->mapWithKeys(fn (Student $student): array => [$student->id => "{$student->name} ({$student->email})"])->all())
                        ->searchable()
                        ->required(),
                    Select::make('course_id')
                        ->label('Course')
                        ->options(fn (): array => Course::query()->orderBy('title')->pluck('title', 'id')->all())
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(fn (?string $state, Set $set) => $set('amount', $state ? Course::query()->find($state)?->price : null)),
                    TextInput::make('amount')->numeric()->minValue(0)->prefix('$')->required(),
                    Select::make('payment_method_id')
                        ->label('Method')
                        ->options(fn (): array => PaymentMethod::query()->orderBy('sort_order')->pluck('name', 'id')->all())
                        ->required(),
                    TextInput::make('reference')->label('Receipt or transfer number')->maxLength(120),
                    Textarea::make('note')->maxLength(1000),
                ])
                ->action(function (array $data): void {
                    /** @var Admin $admin */
                    $admin = Filament::auth()->user();

                    app(PaymentService::class)->recordReceived(
                        $admin,
                        Student::query()->findOrFail($data['student_id']),
                        Course::query()->findOrFail($data['course_id']),
                        (int) $data['amount'],
                        PaymentMethod::query()->findOrFail($data['payment_method_id']),
                        $data['reference'] ?? null,
                        $data['note'] ?? null,
                    );

                    Notification::make()->title('Payment recorded. The student is enrolled.')->success()->send();
                }),
        ];
    }
}
