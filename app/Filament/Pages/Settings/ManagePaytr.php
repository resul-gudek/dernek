<?php

namespace App\Filament\Pages\Settings;

use App\Settings\PaytrSettings;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManagePaytr extends BaseSettingsPage
{
    protected static string $settings = PaytrSettings::class;

    protected static ?string $slug = 'ayarlar/paytr';

    protected static ?string $title = 'Online Ödeme (PayTR)';

    protected static ?string $navigationLabel = 'Online Ödeme (PayTR)';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?int $navigationSort = 3;

    public function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()->columns(2)->schema([
                Toggle::make('enabled')->label('Online aidat ödemesi aktif'),
                Toggle::make('test_mode')->label('Test modu'),
                TextInput::make('merchant_id')->label('Mağaza no (merchant_id)'),
                Select::make('max_installment')
                    ->label('Taksit')
                    ->options([0 => 'Taksit yok (tek çekim)', 2 => '2', 3 => '3', 6 => '6', 9 => '9', 12 => '12'])
                    ->default(0)
                    ->required(),
                TextInput::make('merchant_key')->label('Mağaza parola (merchant_key)')->password()->revealable(),
                TextInput::make('merchant_salt')->label('Mağaza gizli anahtar (merchant_salt)')->password()->revealable(),
                Text::make(fn () => 'PayTR Mağaza Paneli > Ayarlar > Bildirim URL alanına şu adresi girin: '.route('paytr.callback'))
                    ->columnSpanFull(),
            ]),
        ]);
    }
}
