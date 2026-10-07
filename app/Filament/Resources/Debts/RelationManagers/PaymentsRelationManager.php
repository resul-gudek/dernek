<?php

namespace App\Filament\Resources\Debts\RelationManagers;

use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Ödemeler';

    protected static ?string $modelLabel = 'ödeme';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('paid_at', 'desc')
            ->columns([
                TextColumn::make('paid_at')->label('Tarih')->date('d.m.Y')->sortable(),
                TextColumn::make('amount')->label('Tutar')->formatStateUsing(fn ($record) => $record->debt->format($record->amount)),
                TextColumn::make('try_amount')->label('TL karşılığı')->money('TRY')->placeholder('—')
                    ->visible(fn () => $this->getOwnerRecord()->unit === \App\Enums\DebtUnit::Gram),
                TextColumn::make('notes')->label('Not')->placeholder('—'),
                TextColumn::make('created_by')->label('Kaydeden')->state(fn ($record) => $record->transaction?->creator?->name)->placeholder('—'),
            ])
            ->recordActions([
                DeleteAction::make()->modalDescription('Ödeme ve gider tablosundaki karşılığı silinir.'),
            ]);
    }
}
