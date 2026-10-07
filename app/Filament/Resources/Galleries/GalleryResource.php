<?php

namespace App\Filament\Resources\Galleries;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Support\ContentFields;
use App\Models\Gallery;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class GalleryResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Gallery::class;

    protected static ?string $slug = 'galeriler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'galeri';

    protected static ?string $pluralModelLabel = 'Foto Galeri';

    protected static ?int $navigationSort = 6;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()->columns(2)->schema([
                ContentFields::title('Albüm adı')->columnSpanFull(),
                ContentFields::slug(),
                DateTimePicker::make('published_at')->label('Tarih')->default(now()),
                Textarea::make('description')->label('Açıklama')->columnSpanFull(),
                Toggle::make('is_published')->label('Yayında')->default(true),
            ]),
            Section::make('Fotoğraflar')->schema([
                SpatieMediaLibraryFileUpload::make('photos')
                    ->hiddenLabel()
                    ->collection('photos')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->maxFiles(100),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                SpatieMediaLibraryImageColumn::make('photos')->label('')->collection('photos')->limit(3)->stacked()->circular(),
                TextColumn::make('title')->label('Albüm')->searchable(),
                IconColumn::make('is_published')->label('Yayında')->boolean(),
                TextColumn::make('published_at')->label('Tarih')->date('d.m.Y')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
