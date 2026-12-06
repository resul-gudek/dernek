<?php

namespace App\Filament\Resources\MenuItems;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\MenuItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MenuItemResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = MenuItem::class;

    protected static ?string $slug = 'menuler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'menü öğesi';

    protected static ?string $pluralModelLabel = 'Menüler';

    protected static ?int $navigationSort = 9;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('location')->label('Konum')->options(MenuItem::LOCATIONS)->default('header')->required()->live(),
            Select::make('parent_id')
                ->label('Üst menü')
                ->placeholder('— Ana seviye —')
                ->relationship(
                    'parent',
                    'label',
                    fn (Builder $query, Get $get) => $query->whereNull('parent_id')->where('location', $get('location')),
                ),
            TextInput::make('label')->label('Başlık')->required(),
            TextInput::make('url')
                ->label('Bağlantı')
                ->required()
                ->placeholder('/hakkimizda, /haberler veya https://...')
                ->helperText('Sayfalar için: /sayfa/{slug}. Diğer: /haberler, /duyurular, /etkinlikler, /galeri, /faaliyet-raporlari, /iletisim, /uyelik-basvurusu'),
            TextInput::make('description')->label('Kısa açıklama')->maxLength(120)->columnSpanFull()
                ->helperText('İsteğe bağlı. Üst menüde '.(MenuItem::MEGA_THRESHOLD + 1).' ve üzeri alt öğesi olan başlıklar geniş panel olarak açılır; açıklama orada başlığın altında görünür.'),
            TextInput::make('sort')->label('Sıra')->numeric()->default(0),
            Toggle::make('open_in_new_tab')->label('Yeni sekmede aç')->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('label')->label('Başlık')
                    ->formatStateUsing(fn (MenuItem $record, $state) => $record->parent_id ? "— {$state}" : $state),
                TextColumn::make('parent.label')->label('Üst menü')->placeholder('—'),
                TextColumn::make('url')->label('Bağlantı'),
                TextColumn::make('location')->label('Konum')->formatStateUsing(fn ($state) => MenuItem::LOCATIONS[$state] ?? $state)->badge(),
            ])
            ->filters([
                SelectFilter::make('location')->label('Konum')->options(MenuItem::LOCATIONS),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageMenuItems::route('/'),
        ];
    }
}
