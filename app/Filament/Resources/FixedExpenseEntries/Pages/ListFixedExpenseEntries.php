<?php

namespace App\Filament\Resources\FixedExpenseEntries\Pages;

use App\Filament\Resources\FixedExpenseEntries\FixedExpenseEntryResource;
use App\Services\FixedExpenseService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListFixedExpenseEntries extends ListRecords
{
    protected static string $resource = FixedExpenseEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate')
                ->label('Bu ayın kayıtlarını oluştur')
                ->icon('heroicon-o-plus-circle')
                ->action(function () {
                    $count = app(FixedExpenseService::class)->generateForMonth();

                    Notification::make()->title($count ? "{$count} kayıt oluşturuldu." : 'Bu ay için eksik kayıt yok.')->success()->send();
                }),
        ];
    }
}
