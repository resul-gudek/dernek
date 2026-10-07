<?php

namespace App\Filament\Resources\StaticPages;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Support\ContentFields;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PageResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Page::class;

    protected static ?string $slug = 'sayfalar';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'sayfa';

    protected static ?string $pluralModelLabel = 'Sayfalar';

    protected static ?int $navigationSort = 1;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make()->columnSpan(2)->schema([
                ContentFields::title(),
                ContentFields::slug(),
                ContentFields::richEditor(),
            ]),
            Grid::make(1)->columnSpan(1)->schema([
                Section::make()->schema([
                    Toggle::make('is_published')->label('Yayında')->default(true),
                    SpatieMediaLibraryFileUpload::make('cover')->label('Kapak görseli')->collection('cover')->image()->imageEditor(),
                    TextInput::make('meta_description')->label('SEO açıklaması')->maxLength(160),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Başlık')->searchable(),
                TextColumn::make('slug')->label('URL')->prefix('/sayfa/'),
                IconColumn::make('is_published')->label('Yayında')->boolean(),
                TextColumn::make('updated_at')->label('Güncelleme')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
