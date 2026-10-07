<?php

namespace App\Filament\Resources\Members\Pages;

use App\Enums\MemberStatus;
use App\Exports\MembersExport;
use App\Filament\Resources\Members\MemberResource;
use App\Imports\MembersImport;
use App\Models\Member;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Excel\'e Aktar')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => Excel::download(new MembersExport, 'uyeler-'.now()->format('Y-m-d').'.xlsx')),
            Action::make('import')
                ->label('Excel\'den Yükle')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->color('gray')
                ->modalDescription('İlk satır başlık olmalı. Sütunlar: ad, soyad, tc, telefon, eposta, il, ilce, uyelik_tarihi (gg.aa.yyyy). Kayıtlı T.C./e-posta atlanır.')
                ->schema([
                    FileUpload::make('file')
                        ->label('Excel dosyası')
                        ->disk('local')
                        ->directory('imports')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                        ])
                        ->required(),
                ])
                ->action(function (array $data) {
                    $import = new MembersImport;
                    Excel::import($import, $data['file'], 'local');
                    Storage::disk('local')->delete($data['file']);

                    Notification::make()
                        ->title("{$import->created} üye eklendi, ".count($import->skipped).' satır atlandı.')
                        ->body(implode("\n", array_slice($import->skipped, 0, 10)) ?: null)
                        ->success()
                        ->persistent()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('Tümü')];

        foreach (MemberStatus::cases() as $status) {
            $tabs[$status->value] = Tab::make($status->getLabel())
                ->badge(Member::where('status', $status)->count() ?: null)
                ->badgeColor($status->getColor())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', $status));
        }

        return $tabs;
    }
}
