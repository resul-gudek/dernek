<?php

namespace App\Filament\Resources\Campaigns\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RecipientsRelationManager extends RelationManager
{
    protected static string $relationship = 'recipients';

    protected static ?string $title = 'Alıcılar';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.full_name')->label('Üye'),
                TextColumn::make('to')->label('Adres / Numara'),
                TextColumn::make('status')->label('Durum')->badge()
                    ->formatStateUsing(fn (string $state) => ['pending' => 'Bekliyor', 'sent' => 'Gönderildi', 'failed' => 'Hata'][$state] ?? $state)
                    ->color(fn (string $state) => ['pending' => 'gray', 'sent' => 'success', 'failed' => 'danger'][$state] ?? 'gray'),
                TextColumn::make('error')->label('Hata')->limit(60)->placeholder('—'),
                TextColumn::make('sent_at')->label('Gönderim')->dateTime('d.m.Y H:i')->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(['pending' => 'Bekliyor', 'sent' => 'Gönderildi', 'failed' => 'Hata']),
            ]);
    }
}
