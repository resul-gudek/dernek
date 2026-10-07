<?php

namespace App\Filament\Resources\Debts;

use App\Enums\DebtUnit;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Resources\Debts\RelationManagers\PaymentsRelationManager;
use App\Models\Debt;
use App\Services\DebtService;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use UnitEnum;

class DebtResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Debt::class;

    protected static ?string $slug = 'borclarimiz';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|UnitEnum|null $navigationGroup = 'Gelir & Gider';

    protected static ?string $modelLabel = 'borç';

    protected static ?string $pluralModelLabel = 'Borçlarımız';

    protected static ?string $recordTitleAttribute = 'creditor';

    protected static ?int $navigationSort = 2;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function getNavigationBadge(): ?string
    {
        $open = Debt::open()->count();

        return $open ? (string) $open : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Ödenmemiş borçlar';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('creditor')->label('Alacaklı (Kime borçluyuz)')->required()->maxLength(255),
            Select::make('unit')->label('Birim')->options(DebtUnit::class)->default(DebtUnit::Try)->required()->live()->selectablePlaceholder(false),
            TextInput::make('amount')
                ->label('Borç tutarı')
                ->numeric()
                ->minValue(0.001)
                ->prefix(fn (Get $get) => $get('unit') === DebtUnit::Gram->value ? null : '₺')
                ->suffix(fn (Get $get) => $get('unit') === DebtUnit::Gram->value ? 'gr' : null)
                ->required(),
            TextInput::make('description')->label('Açıklama')->maxLength(255)->columnSpanFull(),
            DatePicker::make('incurred_at')->label('Borç tarihi')->default(today()),
            DatePicker::make('due_date')->label('Vade tarihi'),
            Textarea::make('notes')->label('Not')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withSum('payments as paid_total', 'amount'))
            ->defaultSort('due_date')
            ->columns([
                TextColumn::make('creditor')->label('Alacaklı')->searchable(),
                TextColumn::make('description')->label('Açıklama')->searchable()->wrap()->toggleable(),
                TextColumn::make('amount')->label('Borç')->sortable()
                    ->formatStateUsing(fn (Debt $record) => $record->format($record->amount)),
                TextColumn::make('paid_total')->label('Ödenen')
                    ->formatStateUsing(fn (Debt $record) => $record->format($record->paid_total ?? 0)),
                TextColumn::make('remaining')
                    ->label('Kalan')
                    ->formatStateUsing(fn (Debt $record) => $record->format($record->remaining))
                    ->weight('bold')
                    ->color(fn (Debt $record) => $record->isPaidOff() ? 'success' : 'danger')
                    ->summarize(Summarizer::make('remaining_total')->label('Toplam kalan')
                        ->using(fn (QueryBuilder $q) => self::remainingByUnit($q))),
                TextColumn::make('due_date')
                    ->label('Vade')
                    ->date('d.m.Y')
                    ->sortable()
                    ->placeholder('—')
                    ->color(fn (Debt $record) => $record->due_date?->isPast() && ! $record->isPaidOff() ? 'danger' : null),
                TextColumn::make('status')
                    ->label('Durum')
                    ->badge()
                    ->state(fn (Debt $record) => $record->isPaidOff() ? 'Ödendi' : ($record->due_date?->isPast() ? 'Vadesi geçti' : 'Açık'))
                    ->color(fn (string $state) => match ($state) {
                        'Ödendi' => 'success',
                        'Vadesi geçti' => 'danger',
                        default => 'warning',
                    }),
            ])
            ->filters([
                TernaryFilter::make('open')
                    ->label('Durum')
                    ->placeholder('Tümü')
                    ->trueLabel('Ödenmemiş')
                    ->falseLabel('Kapanmış')
                    ->queries(
                        true: fn (Builder $q) => $q->open(),
                        false: fn (Builder $q) => $q->whereNot(fn (Builder $w) => $w->open()),
                        blank: fn (Builder $q) => $q,
                    )
                    ->default(true),
            ])
            ->recordActions([
                self::payAction(),
                EditAction::make(),
                DeleteAction::make()->visible(fn (Debt $record) => $record->payments()->doesntExist()),
            ]);
    }

    /** Birimler karıştırılamayacağından kalan borcu TL / gr olarak ayrı ayrı toplar. */
    private static function remainingByUnit(QueryBuilder $query): string
    {
        /** @var Collection $totals */
        $totals = Debt::whereIn('id', (clone $query)->select('id'))
            ->withSum('payments as paid_total', 'amount')
            ->get()
            ->groupBy(fn (Debt $debt) => $debt->unit->value)
            ->map(fn (Collection $debts) => $debts->sum->remaining)
            ->filter();

        return $totals->isEmpty()
            ? '—'
            : $totals->map(fn ($sum, $unit) => DebtUnit::from($unit)->format($sum))->implode(' + ');
    }

    public static function payAction(): Action
    {
        return Action::make('pay')
            ->label('Ödeme Yap')
            ->icon(Heroicon::OutlinedBanknotes)
            ->color('success')
            ->visible(fn (Debt $record) => ! $record->isPaidOff())
            ->modalHeading(fn (Debt $record) => "{$record->creditor} — kalan ".$record->format($record->remaining))
            ->modalDescription(fn (Debt $record) => $record->unit === DebtUnit::Gram ? 'Gram borcu gram olarak düşer; TL karşılığı girerseniz gider tablosuna da yazılır.' : 'Ödeme otomatik olarak gider tablosuna yazılır.')
            ->schema([
                TextInput::make('amount')
                    ->label(fn (Debt $record) => 'Ödenen tutar ('.$record->unit->symbol().')')
                    ->numeric()
                    ->minValue(0.001)
                    ->maxValue(fn (Debt $record) => $record->remaining)
                    ->default(fn (Debt $record) => $record->remaining)
                    ->required(),
                TextInput::make('try_amount')
                    ->label('TL karşılığı (gider olarak yazılır)')
                    ->helperText('Boş bırakılırsa gider tablosuna kayıt eklenmez.')
                    ->numeric()
                    ->prefix('₺')
                    ->minValue(0.01)
                    ->visible(fn (Debt $record) => $record->unit === DebtUnit::Gram),
                DatePicker::make('paid_at')->label('Ödeme tarihi')->default(today())->required(),
                TextInput::make('notes')->label('Not')->maxLength(255),
            ])
            ->action(function (Debt $record, array $data) {
                app(DebtService::class)->pay($record, (float) $data['amount'], Carbon::parse($data['paid_at']), $data['notes'] ?? null, auth()->id(), isset($data['try_amount']) ? (float) $data['try_amount'] : null);

                Notification::make()->title('Ödeme kaydedildi.')->success()->send();
            });
    }

    public static function getRelations(): array
    {
        return [PaymentsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDebts::route('/'),
            'create' => Pages\CreateDebt::route('/create'),
            'edit' => Pages\EditDebt::route('/{record}/edit'),
        ];
    }
}
