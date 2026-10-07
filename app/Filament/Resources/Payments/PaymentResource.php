<?php

namespace App\Filament\Resources\Payments;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\Payment;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class PaymentResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Payment::class;

    protected static ?string $slug = 'odemeler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Aidat & Ödemeler';

    protected static ?string $modelLabel = 'ödeme';

    protected static ?string $pluralModelLabel = 'Ödemeler';

    protected static ?int $navigationSort = 3;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            TextEntry::make('member.full_name')->label('Üye'),
            TextEntry::make('amount')->label('Tutar')->money('TRY'),
            TextEntry::make('status')->label('Durum')->badge(),
            TextEntry::make('method')->label('Yöntem'),
            TextEntry::make('merchant_oid')->label('Sipariş no')->placeholder('—'),
            TextEntry::make('reference')->label('Referans')->placeholder('—'),
            TextEntry::make('created_at')->label('Oluşturma')->dateTime('d.m.Y H:i'),
            TextEntry::make('paid_at')->label('Ödeme')->dateTime('d.m.Y H:i')->placeholder('—'),
            TextEntry::make('creator.name')->label('Kaydeden')->placeholder('Online'),
            TextEntry::make('dues.description')->label('Kapsanan aidatlar')->listWithLineBreaks()->columnSpanFull(),
            TextEntry::make('failure_reason')->label('Hata nedeni')->placeholder('—')->columnSpanFull(),
            TextEntry::make('notes')->label('Not')->placeholder('—')->columnSpanFull(),
            KeyValueEntry::make('payload')->label('PayTR bildirimi')->columnSpanFull()
                ->visible(fn (Payment $record) => filled($record->payload)),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('member.full_name')->label('Üye')->searchable(['first_name', 'last_name']),
                TextColumn::make('amount')->label('Tutar')->money('TRY')->sortable()
                    ->summarize(Sum::make()->money('TRY')->label('Toplam')),
                TextColumn::make('method')->label('Yöntem')->badge(),
                TextColumn::make('status')->label('Durum')->badge(),
                TextColumn::make('merchant_oid')->label('Sipariş no')->searchable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(PaymentStatus::class)->default(PaymentStatus::Success->value),
                SelectFilter::make('method')->label('Yöntem')->options(PaymentMethod::class),
                Filter::make('date')
                    ->schema([
                        DatePicker::make('from')->label('Başlangıç'),
                        DatePicker::make('until')->label('Bitiş'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['until'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
            ])
            ->recordActions([ViewAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePayments::route('/'),
        ];
    }
}
