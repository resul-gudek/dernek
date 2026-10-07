<?php

namespace App\Filament\Resources\MeetingDecisions;

use App\Enums\DecisionStatus;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Concerns\ScopedToOrgUnits;
use App\Models\MeetingDecision;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/** Toplantı kararlarının görev olarak takip edildiği liste; yeni karar toplantı sayfasından eklenir. */
class MeetingDecisionResource extends Resource
{
    use RestrictedToRoles, ScopedToOrgUnits;

    protected static ?string $model = MeetingDecision::class;

    protected static ?string $slug = 'gorevler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckCircle;

    protected static string|UnitEnum|null $navigationGroup = 'İlçe Yönetimi';

    protected static ?string $modelLabel = 'görev';

    protected static ?string $pluralModelLabel = 'Görevler';

    protected static ?int $navigationSort = 5;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::UnitLead];
    }

    /** Kararın birimi, bağlı olduğu toplantıdan gelir. */
    protected static function scopeToOrgUnits(Builder $query, array $unitIds): Builder
    {
        return $query->whereHas('meeting', fn (Builder $q) => $q->whereIn('org_unit_id', $unitIds));
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('assignees')->label('Görevliler')->relationship('assignees', 'name')->multiple()->preload()->columnSpanFull(),
            DatePicker::make('due_date')->label('Son tarih'),
            Select::make('status')->label('Durum')->options(DecisionStatus::class)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['meeting', 'assignees']))
            ->defaultSort('due_date')
            ->columns([
                TextColumn::make('description')->label('Karar')->wrap()->limit(100)->searchable(),
                TextColumn::make('assignees.name')->label('Görevliler')->badge(),
                TextColumn::make('meeting.title')->label('Toplantı')->description(fn (MeetingDecision $record) => $record->meeting->held_at->format('d.m.Y')),
                TextColumn::make('due_date')->label('Son tarih')->date('d.m.Y')->sortable(),
                TextColumn::make('status')->label('Durum')->badge()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(DecisionStatus::class),
                SelectFilter::make('assignees')->label('Görevli')->relationship('assignees', 'name')->preload(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageMeetingDecisions::route('/')];
    }
}
