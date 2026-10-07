<?php

namespace App\Filament\Resources\PostCategories;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\PostCategory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PostCategoryResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = PostCategory::class;

    protected static ?string $slug = 'haber-kategorileri';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'haber kategorisi';

    protected static ?string $pluralModelLabel = 'Haber Kategorileri';

    protected static ?int $navigationSort = 3;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Ad')->required()->maxLength(100),
            TextInput::make('slug')->label('URL (slug)')->alphaDash()->unique(ignoreRecord: true)->helperText('Boş bırakılırsa addan üretilir.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('posts'))
            ->columns([
                TextColumn::make('name')->label('Ad')->searchable(),
                TextColumn::make('slug')->label('URL'),
                TextColumn::make('posts_count')->label('Haber sayısı'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePostCategories::route('/'),
        ];
    }
}
