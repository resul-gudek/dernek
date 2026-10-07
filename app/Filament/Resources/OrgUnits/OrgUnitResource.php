<?php

namespace App\Filament\Resources\OrgUnits;

use App\Enums\BoardPosition;
use App\Enums\OrgLevel;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Resources\OrgUnits\RelationManagers\AssignmentsRelationManager;
use App\Models\OrgUnit;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use UnitEnum;

class OrgUnitResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = OrgUnit::class;

    protected static ?string $slug = 'teskilat-yapisi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|UnitEnum|null $navigationGroup = 'İlçe Yönetimi';

    protected static ?string $modelLabel = 'komisyon / birim';

    protected static ?string $pluralModelLabel = 'Teşkilat Yapısı';

    protected static ?string $navigationLabel = 'Teşkilat Yapısı';

    protected static ?int $navigationSort = 1;

    protected static function allowedRoles(): array
    {
        return [Role::Manager];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Ad')->required()->maxLength(255)->columnSpanFull(),
            Select::make('parent_id')
                ->label('Bağlı olduğu')
                ->options(fn (?OrgUnit $record) => Arr::except(OrgUnit::selectOptions(includeUnits: false), $record?->id))
                ->placeholder('Yok (yeni başkanlık)')
                ->helperText('Başkanlığa bağlarsanız komisyon, komisyona bağlarsanız birim olur.')
                ->native(false),
            TextInput::make('sort')->label('Sıra')->numeric()->default(0)->minValue(0),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with(['parent', 'activeAssignments.person'])
                ->withMax(['reports as last_report_at' => fn (Builder $q) => $q->where('status', 'submitted')], 'period_start'))
            ->defaultGroup(Group::make('parent.name')
                ->label('Bağlı olduğu')
                ->getTitleFromRecordUsing(fn (OrgUnit $record) => $record->parent?->name ?? 'Başkanlıklar')
                ->collapsible())
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('name')->label('Ad')->searchable()->wrap(),
                TextColumn::make('level')->label('Düzey')->badge(),
                TextColumn::make('head')
                    ->label('Başkan / Sorumlu')
                    ->state(fn (OrgUnit $record) => $record->activeAssignments->firstWhere('position', BoardPosition::Head)?->person?->name)
                    ->placeholder('—'),
                TextColumn::make('members')->label('Güncel görevli')->state(fn (OrgUnit $record) => $record->activeAssignments->count())->badge()->color('gray'),
                TextColumn::make('last_report_at')->label('Son rapor haftası')->date('d.m.Y')->placeholder('Hiç rapor yok'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([SelectFilter::make('level')->label('Düzey')->options(OrgLevel::class)])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->before(function (DeleteAction $action, OrgUnit $record) {
                    if ($record->children()->exists() || $record->meetings()->exists()) {
                        Notification::make()->title('Silinemez')->body('Altında birim veya toplantı kaydı var. Bunun yerine pasif yapabilirsiniz.')->danger()->send();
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
            'index' => Pages\ListOrgUnits::route('/'),
            'create' => Pages\CreateOrgUnit::route('/create'),
            'edit' => Pages\EditOrgUnit::route('/{record}/edit'),
        ];
    }
}
