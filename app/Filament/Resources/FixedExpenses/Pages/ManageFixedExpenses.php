<?php

namespace App\Filament\Resources\FixedExpenses\Pages;

use App\Filament\Resources\FixedExpenses\FixedExpenseResource;
use App\Services\FixedExpenseService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageFixedExpenses extends ManageRecords
{
    protected static string $resource = FixedExpenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Yeni Sabit Gider')
                // Yeni tanım hemen bu ayın takibine de düşsün.
                ->after(fn () => app(FixedExpenseService::class)->generateForMonth()),
        ];
    }
}
