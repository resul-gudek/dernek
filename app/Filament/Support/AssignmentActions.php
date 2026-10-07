<?php

namespace App\Filament\Support;

use App\Models\DistrictBoardMember;
use App\Models\OrgAssignment;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

/** Görev tarihçesi tablolarında ortak kullanılan "görevden al" ve "yerine ata" işlemleri. */
class AssignmentActions
{
    public static function end(): Action
    {
        return Action::make('end')
            ->label('Görevden al')
            ->icon(Heroicon::OutlinedArrowRightStartOnRectangle)
            ->color('warning')
            ->visible(fn (OrgAssignment $record) => $record->isActive())
            ->modalHeading('Görevi sonlandır')
            ->schema([
                DatePicker::make('ended_on')->label('Görev bitiş tarihi')->default(today())->required(),
            ])
            ->action(function (OrgAssignment $record, array $data) {
                $record->end($data['ended_on']);

                Notification::make()->title('Görev sonlandırıldı')->success()->send();
            });
    }

    public static function replace(): Action
    {
        return Action::make('replace')
            ->label('Yerine ata')
            ->icon(Heroicon::OutlinedArrowPath)
            ->visible(fn (OrgAssignment $record) => $record->isActive())
            ->modalHeading('Görevi başkasına devret')
            ->modalDescription('Mevcut görevli seçilen tarihte görevden alınır, yeni kişi aynı görevde o tarihte başlar. Geçmiş kaydı korunur.')
            ->schema(fn (OrgAssignment $record) => [
                Select::make('person_id')
                    ->label('Yeni görevli')
                    ->options(fn () => DistrictBoardMember::query()->whereKeyNot($record->person_id)->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                DatePicker::make('date')->label('Devir tarihi')->default(today())->required(),
            ])
            ->action(function (OrgAssignment $record, array $data) {
                $record->end($data['date'], (int) $data['person_id']);

                Notification::make()->title('Görev devredildi')->success()->send();
            });
    }
}
