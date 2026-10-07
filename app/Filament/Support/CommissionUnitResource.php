<?php

namespace App\Filament\Support;

use App\Enums\BoardPosition;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Resources\OrgUnits\RelationManagers\AssignmentsRelationManager;
use App\Models\OrgUnit;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/**
 * Menüdeki bir komisyonun (Lise, Ortaokul…) teşkilat ağacındaki karşılığını ve birimlerini yönetir.
 * Komisyonun kendisi de listede yer alır, böylece onun görevlileri de atanabilir.
 */
abstract class CommissionUnitResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = OrgUnit::class;

    protected static string|UnitEnum|null $navigationGroup = 'Komisyonlar';

    protected static ?string $modelLabel = 'birim';

    protected static ?string $pluralModelLabel = 'Birimler';

    protected static ?string $navigationLabel = 'Birimler';

    /** OrgUnit.key değeri: lise, ortaokul… */
    abstract public static function commissionKey(): string;

    abstract protected static function pageClass(string $page): string;

    protected static function allowedRoles(): array
    {
        return [Role::Manager];
    }

    public static function commission(): ?OrgUnit
    {
        return OrgUnit::where('key', static::commissionKey())->first();
    }

    public static function getEloquentQuery(): Builder
    {
        $commissionId = static::commission()?->id;

        return parent::getEloquentQuery()
            ->where(fn (Builder $q) => $q->whereKey($commissionId)->orWhere('parent_id', $commissionId));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Ad')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('sort')->label('Sıra')->numeric()->default(0)->minValue(0),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('activeAssignments.person')->orderByRaw('parent_id IS NOT NULL')->orderBy('sort')->orderBy('name'))
            ->paginated(false)
            ->columns([
                TextColumn::make('name')->label('Ad')->searchable()->wrap(),
                TextColumn::make('level')->label('Düzey')->badge(),
                TextColumn::make('head')
                    ->label('Başkan / Sorumlu')
                    ->state(fn (OrgUnit $record) => $record->activeAssignments->firstWhere('position', BoardPosition::Head)?->person?->name)
                    ->placeholder('—'),
                TextColumn::make('members')->label('Güncel görevli')->state(fn (OrgUnit $record) => $record->activeAssignments->count())->badge()->color('gray'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (OrgUnit $record) => $record->parent_id !== null && $record->parent_id === static::commission()?->id)
                    ->before(function (DeleteAction $action, OrgUnit $record) {
                        if ($record->meetings()->exists()) {
                            Notification::make()->title('Silinemez')->body('Bu birime ait toplantı kaydı var. Bunun yerine pasif yapabilirsiniz.')->danger()->send();
                            $action->cancel();
                        }
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [AssignmentsRelationManager::class];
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
