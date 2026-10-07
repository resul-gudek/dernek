<?php

namespace App\Filament\Resources\DistrictBoardMembers\RelationManagers;

use App\Enums\BoardPosition;
use App\Filament\Support\AssignmentActions;
use App\Models\OrgAssignment;
use App\Models\OrgUnit;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assignments';

    protected static ?string $title = 'Görev geçmişi';

    protected static ?string $modelLabel = 'görev';

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('org_unit_id')->label('Komisyon / Birim')->options(fn () => OrgUnit::selectOptions())->searchable()->required()->columnSpanFull(),
            Select::make('position')->label('Görevi')->options(BoardPosition::class)->default(BoardPosition::Member)->required(),
            DatePicker::make('started_on')->label('Başlangıç')->default(today())->required(),
            DatePicker::make('ended_on')->label('Bitiş')->helperText('Görev sürüyorsa boş bırakın.')->afterOrEqual('started_on'),
            TextInput::make('note')->label('Not')->maxLength(255),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('unit.parent')->reorder()->orderByRaw('ended_on IS NULL DESC')->orderByDesc('started_on'))
            ->columns([
                TextColumn::make('unit.name')->label('Komisyon / Birim')->description(fn (OrgAssignment $record) => $record->unit->parent?->name),
                TextColumn::make('position')->label('Görevi')->badge(),
                TextColumn::make('started_on')->label('Başlangıç')->date('d.m.Y'),
                TextColumn::make('ended_on')->label('Bitiş')->date('d.m.Y')->placeholder('Devam ediyor'),
                IconColumn::make('active')->label('Güncel')->state(fn (OrgAssignment $record) => $record->isActive())->boolean(),
            ])
            ->headerActions([CreateAction::make()->label('Göreve ata')])
            ->recordActions([
                AssignmentActions::replace(),
                AssignmentActions::end(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
