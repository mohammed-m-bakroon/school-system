<?php

namespace App\Filament\Resources\PaymentMethods;

use App\Filament\Forms\PhotoUpload;
use App\Filament\Resources\PaymentMethods\Pages\CreatePaymentMethod;
use App\Filament\Resources\PaymentMethods\Pages\EditPaymentMethod;
use App\Filament\Resources\PaymentMethods\Pages\ListPaymentMethods;
use App\Models\PaymentMethod;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Ways students can pay (bank transfer, PalPay, Jawwal Pay, cash...). */
class PaymentMethodResource extends Resource
{
    protected static ?string $model = PaymentMethod::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|\UnitEnum|null $navigationGroup = 'Payments';

    protected static ?string $navigationLabel = 'Payment methods';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Name shown to students')
                ->placeholder('e.g. Bank of Palestine transfer')
                ->required()
                ->maxLength(120),
            TextInput::make('sort_order')->label('Order')->numeric()->minValue(0)->default(0),
            Textarea::make('instructions')
                ->label('Payment details')
                ->helperText('What the student needs to pay: account name and number, wallet number, branch, opening hours... Shown on the second step of the enrollment page.')
                ->rows(5)
                ->maxLength(2000)
                ->columnSpanFull(),
            PhotoUpload::make('payment-methods', 'logo')
                ->label('Logo or QR code (optional)')
                ->columnSpanFull(),
            Toggle::make('requires_reference')->label('Ask for a transfer reference number')->default(true),
            Toggle::make('requires_receipt')->label('Require a receipt photo')->default(true),
            Toggle::make('is_active')
                ->label('Active')
                ->helperText('Students only see active methods.')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('logo')->disk('public')->imageHeight(36),
                TextColumn::make('name')->searchable()
                    ->description(fn (PaymentMethod $record): ?string => $record->instructions ? str($record->instructions)->limit(70)->toString() : null),
                IconColumn::make('requires_reference')->label('Reference')->boolean(),
                IconColumn::make('requires_receipt')->label('Receipt')->boolean(),
                IconColumn::make('is_active')->label('Active')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaymentMethods::route('/'),
            'create' => CreatePaymentMethod::route('/create'),
            'edit' => EditPaymentMethod::route('/{record}/edit'),
        ];
    }
}
