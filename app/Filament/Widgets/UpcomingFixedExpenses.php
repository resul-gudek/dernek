<?php

namespace App\Filament\Widgets;

use App\Filament\Concerns\HasSkeletonPlaceholder;
use App\Filament\Resources\FixedExpenseEntries\FixedExpenseEntryResource;
use App\Models\FixedExpenseEntry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class UpcomingFixedExpenses extends TableWidget
{
    use HasSkeletonPlaceholder;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Yaklaşan ve geciken sabit giderler';

    public static function canView(): bool
    {
        return AssociationStats::canView();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => FixedExpenseEntry::unpaid()
                ->where('due_date', '<=', today()->addDays(14))
                ->with('expense'))
            ->defaultSort('due_date')
            ->paginated(false)
            ->emptyStateHeading('Yaklaşan sabit gider yok')
            ->columns([
                TextColumn::make('expense.name')->label('Gider')->weight('bold'),
                TextColumn::make('due_date')->label('Son ödeme')->date('d.m.Y')
                    ->color(fn (FixedExpenseEntry $record) => $record->isOverdue() ? 'danger' : null),
                TextColumn::make('amount')->label('Tutar')->money('TRY')->placeholder('Fatura bekleniyor'),
                TextColumn::make('state')->label('Durum')->badge()
                    ->state(fn (FixedExpenseEntry $record) => $record->isOverdue() ? 'Gecikti' : 'Yaklaşıyor')
                    ->color(fn (string $state) => $state === 'Gecikti' ? 'danger' : 'warning'),
            ])
            ->recordActions([FixedExpenseEntryResource::payAction()]);
    }
}
