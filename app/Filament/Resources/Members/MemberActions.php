<?php

namespace App\Filament\Resources\Members;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Services\DuesService;
use App\Services\MemberInvitation;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

class MemberActions
{
    /** Aday üyeyi onaylar; e-postası varsa üye paneli daveti gönderir. */
    public static function approve(): Action
    {
        return Action::make('approve')
            ->label('Üyeliği Onayla')
            ->icon(Heroicon::OutlinedCheckBadge)
            ->color('success')
            ->visible(fn (Member $record) => $record->status === MemberStatus::Candidate)
            ->requiresConfirmation()
            ->modalDescription('Üye aktif yapılacak ve e-posta adresi varsa üye paneli daveti gönderilecek.')
            ->action(function (Member $record) {
                $record->update([
                    'status' => MemberStatus::Active,
                    'joined_at' => $record->joined_at ?? today(),
                ]);

                $invited = app(MemberInvitation::class)->send($record);

                Notification::make()
                    ->title('Üyelik onaylandı'.($invited ? ', davet e-postası gönderildi.' : '.'))
                    ->success()
                    ->send();
            });
    }

    /** Üyenin aylık aidat tutarıyla 6 / 12 aylık borç planı oluşturur. */
    public static function duesPlan(): Action
    {
        return Action::make('duesPlan')
            ->label('Aidat Planı Oluştur')
            ->icon(Heroicon::OutlinedCalendarDays)
            ->color('success')
            ->visible(fn (Member $record) => $record->dues_tracking)
            ->modalHeading(fn (Member $record) => "{$record->full_name} — Aidat Planı")
            ->modalDescription('Seçilen sayıda aylık aidat borcu, her ay aynı güne denk gelecek şekilde oluşturulur. Aynı ay için borcu olan aylar atlanır.')
            ->schema([
                Select::make('months')
                    ->label('Periyot')
                    ->options([6 => '6 aylık', 12 => '12 aylık'])
                    ->default(12)
                    ->required(),
                TextInput::make('amount')
                    ->label('Aylık tutar')
                    ->numeric()
                    ->prefix('₺')
                    ->minValue(1)
                    ->default(fn (Member $record) => $record->monthly_dues_amount)
                    ->required(),
                DatePicker::make('start')
                    ->label('İlk son ödeme tarihi')
                    ->default(fn () => now()->startOfMonth()->addMonth()->day(min(now()->day, 28)))
                    ->required(),
            ])
            ->action(function (Member $record, array $data) {
                $created = app(DuesService::class)->generatePlan(
                    $record,
                    (int) $data['months'],
                    Carbon::parse($data['start']),
                    (float) $data['amount'],
                );

                if ($record->monthly_dues_amount === null) {
                    $record->update(['monthly_dues_amount' => $data['amount']]);
                }

                Notification::make()
                    ->title($created ? "{$created} aylık aidat oluşturuldu." : 'Bu aylar için zaten aidat var, yeni kayıt oluşturulmadı.')
                    ->success()
                    ->send();
            });
    }

    public static function invite(): Action
    {
        return Action::make('invite')
            ->label('Panel Daveti Gönder')
            ->icon(Heroicon::OutlinedEnvelope)
            ->color('gray')
            ->visible(fn (Member $record) => filled($record->email) && $record->status !== MemberStatus::Left)
            ->requiresConfirmation()
            ->modalDescription(fn (Member $record) => "{$record->email} adresine şifre belirleme bağlantısı gönderilecek.")
            ->action(function (Member $record) {
                app(MemberInvitation::class)->send($record);

                Notification::make()->title('Davet e-postası gönderildi.')->success()->send();
            });
    }
}
