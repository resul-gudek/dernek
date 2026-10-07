<?php

namespace App\Filament\Actions;

use App\Enums\DueStatus;
use App\Enums\PaymentMethod;
use App\Models\Due;
use App\Services\DuesService;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;

/**
 * Tek bir aylık aidat için ödemeyi hızlıca kaydeder ve gelir tablosuna yazar.
 */
class PayDueAction
{
    public static function make(): Action
    {
        return Action::make('payDue')
            ->label('Ödeme Al')
            ->icon(Heroicon::OutlinedBanknotes)
            ->color('success')
            ->visible(fn (Due $record) => ! $record->isPaid() && $record->status !== DueStatus::Cancelled)
            ->modalHeading(fn (Due $record) => "{$record->description} — ".number_format((float) $record->amount, 2, ',', '.').' ₺')
            ->modalSubmitActionLabel('Ödemeyi Kaydet')
            ->schema([
                DatePicker::make('paid_at')->label('Ödeme tarihi')->default(today())->maxDate(today())->required(),
                Select::make('method')
                    ->label('Ödeme yöntemi')
                    ->options([
                        PaymentMethod::Cash->value => PaymentMethod::Cash->getLabel(),
                        PaymentMethod::BankTransfer->value => PaymentMethod::BankTransfer->getLabel(),
                    ])
                    ->default(PaymentMethod::Cash->value)
                    ->required(),
                TextInput::make('reference')->label('Makbuz / dekont no'),
            ])
            ->action(function (Due $record, array $data) {
                app(DuesService::class)->recordManualPayment(
                    $record->member,
                    new Collection([$record]),
                    PaymentMethod::from($data['method']),
                    $data['reference'] ?? null,
                    null,
                    auth()->id(),
                    Carbon::parse($data['paid_at']),
                );

                Notification::make()->title('Ödeme kaydedildi.')->success()->send();
            });
    }
}
