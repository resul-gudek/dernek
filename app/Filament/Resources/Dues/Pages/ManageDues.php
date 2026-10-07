<?php

namespace App\Filament\Resources\Dues\Pages;

use App\Enums\DueStatus;
use App\Filament\Resources\Dues\DueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ManageDues extends ManageRecords
{
    protected static string $resource = DueResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }

    public function getTabs(): array
    {
        return [
            'unpaid' => Tab::make('Ödenmemiş')->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', DueStatus::unpaid())),
            'paid' => Tab::make('Ödenmiş')->modifyQueryUsing(fn (Builder $query) => $query->where('status', DueStatus::Paid)),
            'all' => Tab::make('Tümü'),
        ];
    }
}
