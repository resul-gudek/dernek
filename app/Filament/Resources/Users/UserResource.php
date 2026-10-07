<?php

namespace App\Filament\Resources\Users;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class UserResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = User::class;

    protected static ?string $slug = 'yoneticiler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Ayarlar';

    protected static ?string $modelLabel = 'yönetici';

    protected static ?string $pluralModelLabel = 'Yöneticiler';

    protected static ?int $navigationSort = 99;

    protected static function allowedRoles(): array
    {
        return []; // yalnızca Süper Admin
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Ad Soyad')->required(),
            TextInput::make('email')->label('E-posta')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('password')
                ->label('Şifre')
                ->password()
                ->revealable()
                ->rule('min:8')
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Değiştirmek istemiyorsanız boş bırakın.' : null),
            CheckboxList::make('roles')
                ->label('Roller')
                ->relationship('roles', 'name')
                ->getOptionLabelFromRecordUsing(fn ($record) => Role::tryFrom($record->name)?->getLabel() ?? $record->name)
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Ad Soyad')->searchable(),
                TextColumn::make('email')->label('E-posta')->searchable(),
                TextColumn::make('roles.name')->label('Roller')->badge()
                    ->formatStateUsing(fn (string $state) => Role::tryFrom($state)?->getLabel() ?? $state),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->visible(fn (User $record) => $record->id !== auth()->id()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageUsers::route('/'),
        ];
    }
}
