<?php

namespace App\Filament\Resources\Sliders;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\Slider;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class SliderResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Slider::class;

    protected static ?string $slug = 'slider';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'slayt';

    protected static ?string $pluralModelLabel = 'Slider';

    protected static ?int $navigationSort = 8;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Başlık')->required(),
            TextInput::make('subtitle')->label('Alt başlık'),
            TextInput::make('eyebrow')->label('Üst etiket')->placeholder('Örn. Yeni Sayı, Etkinlik, Duyuru')->maxLength(40),
            TextInput::make('link')->label('Bağlantı')->placeholder('/haber/ornek veya https://...')->maxLength(255)
                ->regex('~^(/|https?://)~i')->validationMessages(['regex' => 'Bağlantı / veya https:// ile başlamalıdır.']),
            TextInput::make('button_text')->label('Buton yazısı')->placeholder('Detaylı Bilgi')->maxLength(30),
            Toggle::make('is_active')->label('Aktif')->default(true)->inline(false),
            TextInput::make('highlight')->label('Öne çıkan not')->placeholder('Örn. 10 öğrenciye 1 haftalık Umre ödülü!')->columnSpanFull(),
            KeyValue::make('facts')->label('Bilgi kutuları')->keyLabel('Başlık')->valueLabel('Değer')->reorderable()->columnSpanFull(),
            SpatieMediaLibraryFileUpload::make('image')
                ->label('Görsel (önerilen 1920x700)')
                ->collection('image')
                ->image()
                ->imageEditor()
                ->required()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')->label('')->collection('image'),
                TextColumn::make('title')->label('Başlık'),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSliders::route('/'),
        ];
    }
}
