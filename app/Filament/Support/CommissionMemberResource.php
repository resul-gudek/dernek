<?php

namespace App\Filament\Support;

use App\Enums\Commission;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\CommissionMember;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/** Üç komisyon kaynağının ortak tabanı; alt sınıflar yalnızca komisyonu ve menü ayarlarını belirtir. */
abstract class CommissionMemberResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = CommissionMember::class;

    protected static string|UnitEnum|null $navigationGroup = 'Komisyonlar';

    protected static ?string $modelLabel = 'komisyon üyesi';

    abstract public static function commission(): Commission;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function getPluralModelLabel(): string
    {
        return static::commission()->getLabel();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('commission', static::commission());
    }

    public static function form(Schema $schema): Schema
    {
        $isUniversity = static::commission() === Commission::University;

        return $schema->columns(2)->components([
            TextInput::make('name')->label('Ad Soyad')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('phone')->label('Telefon')->tel()->placeholder('5XX XXX XX XX')->maxLength(20),
            TextInput::make('school')->label(static::commission()->schoolLabel())->maxLength(255),
            TextInput::make('grade')
                ->label($isUniversity ? 'Sınıf / Bölüm' : 'Sınıf')
                ->maxLength(100),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Ad Soyad')->searchable()->sortable(),
                TextColumn::make('phone')->label('Telefon')->searchable(),
                TextColumn::make('school')->label(static::commission()->schoolLabel())->searchable()->sortable(),
                TextColumn::make('grade')->label('Sınıf')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => static::pageClass()::route('/'),
        ];
    }

    /** @return class-string<ManageCommissionMembers> */
    abstract protected static function pageClass(): string;
}
