<?php

namespace App\Filament\Resources\Members\RelationManagers;

use App\Enums\DueStatus;
use App\Filament\Actions\PayDueAction;
use App\Filament\Actions\RecordPaymentBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DuesRelationManager extends RelationManager
{
    protected static string $relationship = 'dues';

    protected static ?string $title = 'Aidatlar';

    protected static ?string $modelLabel = 'aidat';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('description')->label('Açıklama')->required()->default('Aidat'),
            TextInput::make('amount')->label('Tutar')->numeric()->prefix('₺')->required(),
            DatePicker::make('due_date')->label('Son ödeme tarihi')->default(today())->required(),
            Select::make('status')->label('Durum')->options(DueStatus::class)->default(DueStatus::Pending)->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('due_date', 'desc')
            ->columns([
                TextColumn::make('description')->label('Açıklama'),
                TextColumn::make('amount')->label('Tutar')->money('TRY'),
                TextColumn::make('due_date')->label('Son ödeme')->date('d.m.Y')->sortable(),
                TextColumn::make('status')->label('Durum')->badge(),
                TextColumn::make('paid_at')->label('Ödeme tarihi')->dateTime('d.m.Y H:i')->placeholder('—'),
            ])
            ->headerActions([
                CreateAction::make()->label('Tekil aidat / borç ekle'),
            ])
            ->recordActions([
                PayDueAction::make(),
                EditAction::make(),
                DeleteAction::make()->visible(fn ($record) => ! $record->isPaid()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    RecordPaymentBulkAction::make(),
                ]),
            ]);
    }
}
