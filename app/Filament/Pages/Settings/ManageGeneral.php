<?php

namespace App\Filament\Pages\Settings;

use App\Settings\GeneralSettings;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageGeneral extends BaseSettingsPage
{
    protected static string $settings = GeneralSettings::class;

    protected static ?string $slug = 'ayarlar/genel';

    protected static ?string $title = 'Genel Ayarlar';

    protected static ?string $navigationLabel = 'Genel';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 1;

    public function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Site')->columns(2)->schema([
                TextInput::make('site_name')->label('Dernek adı')->required(),
                ColorPicker::make('primary_color')->label('Ana renk')->required()->regex('/^#[0-9a-fA-F]{3,8}$/'),
                Textarea::make('site_description')->label('Kısa açıklama (SEO)')->columnSpanFull(),
                FileUpload::make('logo')->label('Logo')->image()->disk('public')->directory('site'),
            ]),
            Section::make('Duyuru Şeridi')->description('Sitenin en üstünde, menünün üzerinde tek satırlık duyuru gösterir.')->columns(2)->schema([
                Toggle::make('announcement_enabled')->label('Duyuru şeridini göster')->columnSpanFull(),
                TextInput::make('announcement_text')->label('Duyuru metni')->maxLength(140)
                    ->helperText('Kısa tutun; mobilde tek satıra sığmayan kısım kesilir.'),
                TextInput::make('announcement_url')->label('Bağlantı (isteğe bağlı)')->placeholder('/etkinlikler')
                    ->helperText('Site içi yol (/etkinlikler) veya tam adres.'),
            ]),
            Section::make('KVKK')->schema([
                RichEditor::make('kvkk_text')->label('KVKK aydınlatma metni')
                    ->helperText('Üyelik başvuru formunda ve /kvkk sayfasında gösterilir.'),
            ]),
            Section::make('Bakım Modu')->schema([
                Toggle::make('maintenance_mode')->label('Site bakımda')
                    ->helperText('Açıkken ziyaretçiler bakım sayfasını görür; yönetim paneli çalışmaya devam eder.'),
                TextInput::make('maintenance_message')->label('Bakım mesajı'),
            ]),
        ]);
    }
}
