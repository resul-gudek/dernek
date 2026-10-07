<?php

namespace App\Filament\Resources\FixedExpenseEntries;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\FixedExpenseEntry;
use App\Services\FixedExpenseService;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class FixedExpenseEntryResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = FixedExpenseEntry::class;

    protected static ?string $slug = 'sabit-gider-takibi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static string|UnitEnum|null $navigationGroup = 'Gelir & Gider';

    protected static ?string $modelLabel = 'ödeme';

    protected static ?string $pluralModelLabel = 'Sabit Gider Takibi';

    protected static ?int $navigationSort = 3;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $due = FixedExpenseEntry::unpaid()->where('due_date', '<=', today()->addDays(7))->count();

        return $due ? (string) $due : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return FixedExpenseEntry::unpaid()->where('due_date', '<', today())->exists() ? 'danger' : 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Vadesi 7 gün içinde olan veya geçmiş ödenmemiş sabit giderler';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('expense.category'))
            ->defaultSort('due_date')
            ->columns([
                TextColumn::make('expense.name')->label('Gider')->searchable()->weight('bold'),
                TextColumn::make('period')->label('Dönem')->date('F Y')->sortable(),
                TextColumn::make('due_date')
                    ->label('Son ödeme')
                    ->date('d.m.Y')
                    ->sortable()
                    ->color(fn (FixedExpenseEntry $record) => $record->isOverdue() ? 'danger' : null),
                TextColumn::make('amount')
                    ->label('Tutar')
                    ->money('TRY')
                    ->placeholder(fn (FixedExpenseEntry $record) => $record->expense->expected_amount ? null : 'Fatura bekleniyor')
                    ->summarize(Sum::make()->label('Toplam')->money('TRY')),
                TextColumn::make('status')
                    ->label('Durum')
                    ->badge()
                    ->state(fn (FixedExpenseEntry $record) => match (true) {
                        $record->isPaid() => 'Ödendi',
                        $record->isOverdue() => 'Gecikti',
                        $record->due_date->lte(today()->addDays($record->expense->remind_days_before)) => 'Yaklaşıyor',
                        default => 'Bekliyor',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Ödendi' => 'success',
                        'Gecikti' => 'danger',
                        'Yaklaşıyor' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('paid_at')->label('Ödeme tarihi')->date('d.m.Y')->placeholder('—'),
            ])
            ->filters([
                TernaryFilter::make('paid')
                    ->label('Durum')
                    ->placeholder('Tümü')
                    ->trueLabel('Ödenenler')
                    ->falseLabel('Ödenmemişler')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNotNull('paid_at'),
                        false: fn (Builder $q) => $q->whereNull('paid_at'),
                        blank: fn (Builder $q) => $q,
                    )
                    ->default(false),
                SelectFilter::make('fixed_expense_id')->label('Gider')->relationship('expense', 'name'),
                Filter::make('overdue')->label('Yalnızca geciken')
                    ->query(fn (Builder $q) => $q->unpaid()->where('due_date', '<', today())),
            ])
            ->recordActions([
                self::payAction(),
                Action::make('undo')
                    ->label('Ödemeyi geri al')
                    ->icon(Heroicon::OutlinedArrowUturnLeft)
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalDescription('Gider tablosundaki ilgili kayıt da silinir.')
                    ->visible(fn (FixedExpenseEntry $record) => $record->isPaid())
                    ->action(function (FixedExpenseEntry $record) {
                        app(FixedExpenseService::class)->undo($record);
                        Notification::make()->title('Ödeme geri alındı.')->success()->send();
                    }),
            ]);
    }

    public static function payAction(): Action
    {
        return Action::make('pay')
            ->label('Ödendi')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->visible(fn (FixedExpenseEntry $record) => ! $record->isPaid())
            ->modalHeading(fn (FixedExpenseEntry $record) => $record->title())
            ->modalDescription('Ödeme otomatik olarak gider tablosuna yazılır.')
            ->schema([
                TextInput::make('amount')
                    ->label('Ödenen tutar')
                    ->numeric()->prefix('₺')->minValue(0.01)
                    ->default(fn (FixedExpenseEntry $record) => $record->expectedAmount())
                    ->required(),
                DatePicker::make('paid_at')->label('Ödeme tarihi')->default(today())->required(),
            ])
            ->action(function (FixedExpenseEntry $record, array $data) {
                app(FixedExpenseService::class)->pay($record, (float) $data['amount'], Carbon::parse($data['paid_at']), auth()->id());

                Notification::make()->title('Ödeme kaydedildi.')->success()->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFixedExpenseEntries::route('/'),
        ];
    }
}
