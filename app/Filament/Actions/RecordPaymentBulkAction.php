<?php

namespace App\Filament\Actions;

use App\Enums\DueStatus;
use App\Enums\PaymentMethod;
use App\Models\Due;
use App\Services\DuesService;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;

/**
 * Seçili ödenmemiş aidatlar için elden / havale ödemesi kaydeder (her üye için ayrı ödeme kaydı).
 */
class RecordPaymentBulkAction
{
    public static function make(): BulkAction
    {
        return BulkAction::make('recordPayment')
            ->label('Ödeme Al (Nakit / Havale)')
            ->icon(Heroicon::OutlinedBanknotes)
            ->color('success')
            ->schema([
                Select::make('method')
                    ->label('Ödeme yöntemi')
                    ->options([
                        PaymentMethod::Cash->value => PaymentMethod::Cash->getLabel(),
                        PaymentMethod::BankTransfer->value => PaymentMethod::BankTransfer->getLabel(),
                    ])
                    ->default(PaymentMethod::Cash->value)
                    ->required(),
                TextInput::make('reference')->label('Makbuz / dekont no'),
                Textarea::make('notes')->label('Not'),
            ])
            ->action(function (Collection $records, array $data) {
                $unpaid = $records->filter(fn (Due $due) => in_array($due->status, DueStatus::unpaid(), true));

                if ($unpaid->isEmpty()) {
                    Notification::make()->title('Seçilenler arasında ödenmemiş aidat yok.')->warning()->send();

                    return;
                }

                $unpaid->load('member')->groupBy('member_id')->each(fn (Collection $dues) => app(DuesService::class)->recordManualPayment(
                    $dues->first()->member,
                    $dues,
                    PaymentMethod::from($data['method']),
                    $data['reference'] ?? null,
                    $data['notes'] ?? null,
                    auth()->id(),
                ));

                Notification::make()
                    ->title($unpaid->count().' aidat ödendi olarak işaretlendi.')
                    ->success()
                    ->send();
            })
            ->deselectRecordsAfterCompletion();
    }
}
