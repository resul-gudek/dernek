<?php

namespace App\Filament\Resources\DistrictBoardMembers;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Resources\DistrictBoardMembers\RelationManagers\AssignmentsRelationManager;
use App\Models\DistrictBoardMember;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class DistrictBoardMemberResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = DistrictBoardMember::class;

    protected static ?string $slug = 'kisiler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'İlçe Yönetimi';

    protected static ?string $modelLabel = 'kişi';

    protected static ?string $pluralModelLabel = 'Kişiler';

    protected static ?int $navigationSort = 2;

    protected static function allowedRoles(): array
    {
        return [Role::Manager];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Ad Soyad')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('phone')->label('Telefon')->tel()->placeholder('5XX XXX XX XX')->maxLength(20)
                ->helperText('Toplantı bildirimleri bu numaraya SMS olarak gider.'),
            TextInput::make('email')->label('E-posta')->email()->maxLength(255)
                ->helperText('Telefon yoksa bildirim e-posta ile gider.'),
            Select::make('user_id')
                ->label('Panel kullanıcısı')
                ->relationship('user', 'name')
                ->searchable()
                ->preload()
                ->helperText('Kişi panele giriş yapacaksa kullanıcısını seçin; yalnızca başkan/sorumlu, yardımcı veya sekreter olduğu birimlerin toplantı ve raporlarını görür.')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('activeAssignments.unit'))
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Ad Soyad')->searchable()->sortable(),
                TextColumn::make('phone')->label('Telefon')->searchable(),
                TextColumn::make('duties')
                    ->label('Güncel görevleri')
                    ->state(fn (DistrictBoardMember $record) => $record->activeAssignments
                        ->map(fn ($a) => "{$a->unit->name} — {$a->position->getLabel()}")->all())
                    ->listWithLineBreaks()
                    ->bulleted()
                    ->placeholder('Görevi yok'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getRelations(): array
    {
        return [AssignmentsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDistrictBoardMembers::route('/'),
            'create' => Pages\CreateDistrictBoardMember::route('/create'),
            'edit' => Pages\EditDistrictBoardMember::route('/{record}/edit'),
        ];
    }
}
