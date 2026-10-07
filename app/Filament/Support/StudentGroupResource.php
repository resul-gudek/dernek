<?php

namespace App\Filament\Support;

use App\Enums\Role;
use App\Enums\StudentGroupType;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\StudentGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/** Karavan (lise) ve Kâşif (ortaokul) grupları için ortak taban; gruplar öğrencilerini ilişki sekmesinde tutar. */
abstract class StudentGroupResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = StudentGroup::class;

    protected static string|UnitEnum|null $navigationGroup = 'Komisyonlar';

    abstract public static function groupType(): StudentGroupType;

    abstract protected static function pageClass(string $page): string;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function getModelLabel(): string
    {
        return static::groupType()->getLabel();
    }

    public static function getPluralModelLabel(): string
    {
        return static::groupType()->pluralLabel();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', static::groupType());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Grup adı')->required()->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withCount('students'))
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Grup')->searchable()->sortable(),
                TextColumn::make('students_count')->label('Öğrenci')->badge()->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [StudentsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => static::pageClass('list')::route('/'),
            'create' => static::pageClass('create')::route('/create'),
            'edit' => static::pageClass('edit')::route('/{record}/edit'),
        ];
    }
}
