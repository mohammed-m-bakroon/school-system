<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Payment;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('student.name')->label('Student'),
                TextEntry::make('student.email')->label('Email')->copyable(),
                TextEntry::make('course.title')->label('Course'),
                TextEntry::make('amount')->prefix('$'),
                TextEntry::make('method')->label('Method')->formatStateUsing(fn (Payment $record): string => $record->methodLabel()),
                TextEntry::make('reference')->label('Transfer reference')->placeholder('—')->copyable(),
                TextEntry::make('status')->badge(),
                TextEntry::make('created_at')->label('Sent')->dateTime(),
                TextEntry::make('note')->label('Student note')->placeholder('—')->columnSpanFull(),
                TextEntry::make('reviewer.name')->label('Reviewed by')->placeholder('—'),
                TextEntry::make('reviewed_at')->dateTime()->placeholder('—'),
                TextEntry::make('rejection_reason')->placeholder('—')->columnSpanFull()
                    ->visible(fn (Payment $record): bool => filled($record->rejection_reason)),
                // Private disk: Filament shows it through a short-lived signed URL.
                ImageEntry::make('receipt')
                    ->disk(Payment::RECEIPT_DISK)
                    ->visibility('private')
                    ->imageHeight(420)
                    ->columnSpanFull()
                    ->visible(fn (Payment $record): bool => $record->receipt !== null && ! Str::endsWith(strtolower($record->receipt), '.pdf')),
            ]);
    }
}
