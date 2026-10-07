<?php

namespace App\Filament\Support;

use App\Imports\SpreadsheetImport;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

/** Liste sayfalarında ve ilişki sekmelerinde ortak kullanılan Excel indirme/yükleme düğmeleri. */
class ExcelActions
{
    /** @param  Closure(): object  $export  Maatwebsite dışa aktarma nesnesi üreten fonksiyon */
    public static function export(Closure $export, string $filePrefix): Action
    {
        return Action::make('export')
            ->label('Excel\'e Aktar')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->color('gray')
            ->action(fn () => Excel::download($export(), $filePrefix.'-'.now()->format('Y-m-d').'.xlsx'));
    }

    /**
     * @param  Closure(): SpreadsheetImport  $import  Her yüklemede yeni içe aktarma nesnesi üreten fonksiyon
     * @param  string  $columns  Kullanıcıya gösterilen beklenen sütunlar
     * @param  string  $noun  "kişi", "öğrenci"… bildirimde sayıdan sonra gelir
     */
    public static function import(Closure $import, string $columns, string $noun): Action
    {
        return Action::make('import')
            ->label('Excel\'den Yükle')
            ->icon(Heroicon::OutlinedArrowUpTray)
            ->color('gray')
            ->modalHeading('Excel\'den yükle')
            ->modalDescription("İlk satır başlık olmalı. Sütunlar: {$columns}. Aynı kayıt zaten varsa atlanır. En kolayı: önce \"Excel'e Aktar\" ile dosyayı indirip aynı biçimde doldurmak.")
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
            ->action(function (array $data) use ($import, $noun) {
                $importer = $import();
                Excel::import($importer, $data['file'], 'local');
                Storage::disk('local')->delete($data['file']);

                Notification::make()
                    ->title("{$importer->created} {$noun} eklendi, ".count($importer->skipped).' satır atlandı.')
                    ->body(implode("\n", array_slice($importer->skipped, 0, 10)) ?: null)
                    ->success()
                    ->persistent()
                    ->send();
            });
    }
}
