<?php

namespace App\Filament\Pages\Settings;

use App\Settings\MailSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ManageMail extends BaseSettingsPage
{
    protected static string $settings = MailSettings::class;

    protected static ?string $slug = 'ayarlar/e-posta';

    protected static ?string $title = 'E-posta (SMTP) Ayarları';

    protected static ?string $navigationLabel = 'E-posta (SMTP)';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?int $navigationSort = 5;

    public function form(Schema $schema): Schema
    {
        $custom = fn (Get $get) => (bool) $get('use_custom_smtp');

        return $schema->columns(1)->components([
            Section::make()->columns(2)->schema([
                Toggle::make('use_custom_smtp')
                    ->label('Özel SMTP sunucusu kullan')
                    ->helperText('Kapalıyken .env dosyasındaki MAIL_* ayarları kullanılır.')
                    ->live()
                    ->columnSpanFull(),
                TextInput::make('host')->label('Sunucu')->visible($custom)->required($custom),
                TextInput::make('port')->label('Port')->numeric()->visible($custom)->required($custom),
                TextInput::make('username')->label('Kullanıcı adı')->visible($custom),
                TextInput::make('password')->label('Şifre')->password()->revealable()->visible($custom),
                Select::make('encryption')->label('Şifreleme')->options(['tls' => 'TLS (587)', 'ssl' => 'SSL (465)'])->visible($custom),
                TextInput::make('from_address')->label('Gönderen adresi')->email()->visible($custom),
                TextInput::make('from_name')->label('Gönderen adı')->visible($custom),
            ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('test')
                ->label('Test E-postası Gönder')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->schema([TextInput::make('email')->label('Alıcı')->email()->required()->default(fn () => auth()->user()->email)])
                ->action(function (array $data) {
                    try {
                        Mail::raw('Bu bir test e-postasıdır.', fn ($m) => $m->to($data['email'])->subject('Test e-postası'));
                        Notification::make()->title('Test e-postası gönderildi.')->success()->send();
                    } catch (Throwable $e) {
                        Notification::make()->title('Gönderilemedi')->body($e->getMessage())->danger()->send();
                    }
                }),
        ];
    }
}
