<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Enums\TransactionType;
use App\Filament\Resources\Transactions\TransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ManageTransactions extends ManageRecords
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Yeni Kayıt')];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Tümü'),
            'income' => Tab::make('Gelirler')->modifyQueryUsing(fn (Builder $query) => $query->where('type', TransactionType::Income)),
            'expense' => Tab::make('Giderler')->modifyQueryUsing(fn (Builder $query) => $query->where('type', TransactionType::Expense)),
        ];
    }
}
