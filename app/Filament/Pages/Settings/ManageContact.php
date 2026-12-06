<?php

namespace App\Filament\Pages\Settings;

use App\Settings\ContactSettings;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageContact extends BaseSettingsPage
{
    protected static string $settings = ContactSettings::class;

    protected static ?string $slug = 'ayarlar/iletisim';

    protected static ?string $title = 'İletişim & Sosyal Medya';

    protected static ?string $navigationLabel = 'İletişim & Sosyal Medya';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhone;

    protected static ?int $navigationSort = 2;

    public function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('İletişim')->columns(2)->schema([
                TextInput::make('phone')->label('Telefon')->tel(),
                TextInput::make('email')->label('E-posta')->email(),
                Textarea::make('address')->label('Adres')->columnSpanFull(),
                TextInput::make('map_embed_url')
                    ->label('Google Maps embed adresi')
                    ->url()
                    ->helperText('Google Maps > Paylaş > Harita yerleştir > iframe içindeki src adresi.')
                    ->columnSpanFull(),
            ]),
            Section::make('Sosyal Medya')->columns(2)->schema([
                TextInput::make('facebook')->label('Facebook')->url(),
                TextInput::make('instagram')->label('Instagram')->url(),
                TextInput::make('instagram_secondary')
                    ->label('Ek Instagram hesabı')
                    ->url()
                    ->helperText('İsteğe bağlı. Ana sayfadaki sosyal medya bölümünde ayrı bir kart olarak gösterilir.'),
                TextInput::make('instagram_secondary_label')->label('Ek Instagram hesabı başlığı')->placeholder('Kadın Kolları'),
                TextInput::make('x')->label('X (Twitter)')->url(),
                TextInput::make('youtube')->label('YouTube')->url(),
                TextInput::make('nsosyal')->label('NSosyal')->url(),
                TextInput::make('youtube_channel_id')
                    ->label('YouTube kanal ID')
                    ->placeholder('UCxxxxxxxxxxxxxxxxxxxxxx')
                    ->regex('/^UC[\w-]{22}$/')
                    ->helperText('Ana sayfada son videolar gösterilir. Kanal sayfası > Hakkında > Kanalı paylaş > Kanal kimliğini kopyala.'),
                TextInput::make('whatsapp')->label('WhatsApp numarası')->placeholder('905XXXXXXXXX'),
            ]),
        ]);
    }
}
