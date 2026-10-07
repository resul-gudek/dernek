<?php

namespace App\Filament\Pages\Settings;

use App\Services\Sms\SmsProvider;
use App\Settings\SmsSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Throwable;

class ManageSms extends BaseSettingsPage
{
    protected static string $settings = SmsSettings::class;

    protected static ?string $slug = 'ayarlar/sms';

    protected static ?string $title = 'SMS Ayarları';

    protected static ?string $navigationLabel = 'SMS';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDevicePhoneMobile;

    protected static ?int $navigationSort = 4;

    public function form(Schema $schema): Schema
    {
        $isXml = fn (Get $get) => $get('driver') === 'xml';

        return $schema->columns(1)->components([
            Section::make()->columns(2)->schema([
                Select::make('driver')
                    ->label('Sağlayıcı')
                    ->options([
                        'log' => 'Test (gönderme, log dosyasına yaz)',
                        'xml' => 'XML API (eski sistemle uyumlu)',
                    ])
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                TextInput::make('api_url')->label('API adresi')->url()->visible($isXml)->required($isXml)->columnSpanFull(),
                TextInput::make('username')->label('Kullanıcı adı')->visible($isXml),
                TextInput::make('password')->label('Şifre')->password()->revealable()->visible($isXml),
                TextInput::make('header')->label('Gönderici adı (başlık)')->visible($isXml),
            ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('test')
                ->label('Test SMS Gönder')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->schema([TextInput::make('phone')->label('Telefon')->tel()->required()->placeholder('5XXXXXXXXX')])
                ->action(function (array $data) {
                    try {
                        app(SmsProvider::class)->send(preg_replace('/\D/', '', $data['phone']), 'Test mesajıdır.');
                        Notification::make()->title('Test SMS gönderildi.')->success()->send();
                    } catch (Throwable $e) {
                        Notification::make()->title('Gönderilemedi')->body($e->getMessage())->danger()->send();
                    }
                }),
        ];
    }
}
