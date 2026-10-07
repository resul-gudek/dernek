<?php

namespace App\Filament\Resources\Meetings\Pages;

use App\Filament\Resources\Meetings\MeetingResource;
use App\Models\Meeting;
use App\Services\MeetingNotifier;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditMeeting extends EditRecord
{
    protected static string $resource = MeetingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('inviteMembers')
                ->label('Birim üyelerini ekle')
                ->icon(Heroicon::OutlinedUserPlus)
                ->color('gray')
                ->visible(fn (Meeting $record) => $record->org_unit_id !== null)
                ->action(function (Meeting $record) {
                    $added = $record->inviteDefaultMembers();
                    $this->refreshFormData(['attendees']);

                    Notification::make()->title($added ? "{$added} kişi davetli listesine eklendi" : 'Eklenecek yeni görevli yok')->success()->send();
                }),
            Action::make('notify')
                ->label('Bildirim gönder')
                ->icon(Heroicon::OutlinedBellAlert)
                ->requiresConfirmation()
                ->modalHeading('Davetlilere bildirim gönderilsin mi?')
                ->modalDescription('Mazeretli olanlar hariç tüm davetlilere SMS (telefon yoksa e-posta) gider. Kaydedilmemiş değişiklikleri önce kaydedin.')
                ->visible(fn (Meeting $record) => $record->attendees()->exists())
                ->action(function (Meeting $record, MeetingNotifier $notifier) {
                    $result = $notifier->remind($record);
                    $this->refreshFormData(['attendees']);

                    Notification::make()
                        ->title("{$result['sent']} kişiye gönderildi")
                        ->body("{$result['failed']} hatalı, {$result['skipped']} atlandı (iletişim bilgisi yok veya mazeretli).")
                        ->color($result['failed'] ? 'warning' : 'success')
                        ->send();
                }),
            DeleteAction::make(),
        ];
    }
}
