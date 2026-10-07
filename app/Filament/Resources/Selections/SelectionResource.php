<?php

namespace App\Filament\Resources\Selections;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\Selection;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class SelectionResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Selection::class;

    protected static ?string $slug = 'seckiler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'seçki';

    protected static ?string $pluralModelLabel = 'Seçkiler';

    protected static ?int $navigationSort = 9;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('category')
                ->label('Sekme')
                ->datalist(Selection::CATEGORIES)
                ->helperText('Aynı sekme adını taşıyan seçkiler ana sayfada birlikte listelenir.')
                ->required(),
            TextInput::make('title')->label('Başlık')->required(),
            Textarea::make('description')->label('Açıklama')->rows(3)->columnSpanFull(),
            TextInput::make('link')->label('Bağlantı')->placeholder('/sayfa/ornek veya https://...'),
            Toggle::make('is_active')->label('Aktif')->default(true)->inline(false),
            SpatieMediaLibraryFileUpload::make('image')
                ->label('Kapak görseli')
                ->collection('image')
                ->image()
                ->imageEditor()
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
                TextColumn::make('category')->label('Sekme')->badge(),
                TextColumn::make('title')->label('Başlık')->searchable()->wrap(),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Sekme')
                    ->options(fn () => Selection::query()->distinct()->orderBy('category')->pluck('category', 'category')->all()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSelections::route('/'),
        ];
    }
}
