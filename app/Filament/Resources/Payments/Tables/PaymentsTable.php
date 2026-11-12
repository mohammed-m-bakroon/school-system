<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Enums\PaymentStatus;
use App\Exceptions\SchoolException;
use App\Models\Admin;
use App\Models\Payment;
use App\Services\PaymentService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Student')->searchable()->description(fn (Payment $record): string => (string) $record->student?->email),
                TextColumn::make('course.title')->label('Course')->searchable(),
                TextColumn::make('amount')->prefix('$')->sortable(),
                TextColumn::make('method')->label('Method')->formatStateUsing(fn (Payment $record): string => $record->methodLabel()),
                TextColumn::make('reference')->label('Reference')->searchable()->placeholder('—')->copyable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('created_at')->label('Sent')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(PaymentStatus::class)->default(PaymentStatus::Pending->value),
                SelectFilter::make('course')->relationship('course', 'title')->searchable()->preload(),
            ])
            ->recordActions([
                ViewAction::make(),

                Action::make('receipt')
                    ->label('Receipt')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->visible(fn (Payment $record): bool => $record->receipt !== null)
                    ->action(fn (Payment $record): StreamedResponse => Storage::disk(Payment::RECEIPT_DISK)->download(
                        $record->receipt,
                        "receipt-{$record->id}.".pathinfo($record->receipt, PATHINFO_EXTENSION),
                    )),

                Action::make('approve')
                    ->label('Approve')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (Payment $record): bool => $record->status === PaymentStatus::Pending)
                    ->requiresConfirmation()
                    ->modalHeading('Approve this payment?')
                    ->modalDescription(fn (Payment $record): string => "Check that \${$record->amount} really arrived. {$record->student?->name} will be enrolled in {$record->course?->title} and emailed.")
                    ->action(function (Payment $record): void {
                        self::run(fn () => app(PaymentService::class)->approve($record, self::admin()), 'Payment approved. The student is enrolled.');
                    }),

                Action::make('reject')
                    ->label('Reject')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->visible(fn (Payment $record): bool => $record->status === PaymentStatus::Pending)
                    ->schema([
                        Textarea::make('reason')
                            ->label('Reason (sent to the student)')
                            ->placeholder('e.g. The transfer reference does not match any payment we received.')
                            ->required()
                            ->maxLength(500),
                    ])
                    ->action(function (Payment $record, array $data): void {
                        self::run(fn () => app(PaymentService::class)->reject($record, self::admin(), $data['reason']), 'Payment rejected. The student was emailed the reason.');
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function admin(): Admin
    {
        /** @var Admin */
        return Filament::auth()->user();
    }

    private static function run(callable $callback, string $success): void
    {
        try {
            $callback();
            Notification::make()->title($success)->success()->send();
        } catch (SchoolException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();
        }
    }
}
