<?php

namespace App\Filament\Resources\TransactionCategories;

use App\Enums\Role;
use App\Enums\TransactionType;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\TransactionCategory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class TransactionCategoryResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = TransactionCategory::class;

    protected static ?string $slug = 'gelir-gider-kategorileri';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Gelir & Gider';

    protected static ?string $modelLabel = 'kategori';

    protected static ?string $pluralModelLabel = 'Kategoriler';

    protected static ?int $navigationSort = 3;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->label('Tür')
                ->options(TransactionType::class)
                ->required()
                ->disabled(fn (?TransactionCategory $record) => $record?->exists)
                ->dehydrated(),
            TextInput::make('name')
                ->label('Kategori adı')
                ->required()
                ->maxLength(100)
                ->disabled(fn (?TransactionCategory $record) => (bool) $record?->is_system)
                ->unique(ignoreRecord: true, modifyRuleUsing: fn ($rule, $get) => $rule->where('type', $get('type'))),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('transactions'))
            ->defaultSort('type')
            ->columns([
                TextColumn::make('name')->label('Kategori')->searchable(),
                TextColumn::make('type')->label('Tür')->badge()->sortable(),
                TextColumn::make('transactions_count')->label('Kayıt sayısı'),
            ])
            ->filters([
                SelectFilter::make('type')->label('Tür')->options(TransactionType::class),
            ])
            ->recordActions([
                EditAction::make()->hidden(fn (TransactionCategory $record) => $record->is_system),
                DeleteAction::make()->hidden(fn (TransactionCategory $record) => $record->is_system || $record->transactions_count > 0),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTransactionCategories::route('/'),
        ];
    }
}
