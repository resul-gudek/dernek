<?php

namespace App\Filament\Resources\Members\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Ödemeler';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i'),
                TextColumn::make('amount')->label('Tutar')->money('TRY'),
                TextColumn::make('method')->label('Yöntem')->badge(),
                TextColumn::make('status')->label('Durum')->badge(),
                TextColumn::make('dues.description')->label('Aidatlar')->listWithLineBreaks()->limitList(3),
                TextColumn::make('reference')->label('Referans')->placeholder('—'),
                TextColumn::make('failure_reason')->label('Hata')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}
