<?php

namespace App\Filament\Resources\OrgUnits\RelationManagers;

use App\Enums\BoardPosition;
use App\Filament\Support\AssignmentActions;
use App\Models\OrgAssignment;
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
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assignments';

    protected static ?string $title = 'Görevliler ve görev geçmişi';

    protected static ?string $modelLabel = 'görev';

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('person_id')
                ->label('Kişi')
                ->relationship('person', 'name')
                ->searchable()
                ->preload()
                ->required()
                ->createOptionForm([
                    TextInput::make('name')->label('Ad Soyad')->required(),
                    TextInput::make('phone')->label('Telefon')->tel(),
                    TextInput::make('email')->label('E-posta')->email(),
                ])
                ->columnSpanFull(),
            Select::make('position')->label('Görevi')->options(BoardPosition::class)->default(BoardPosition::Member)->required(),
            DatePicker::make('started_on')->label('Başlangıç')->default(today())->required(),
            DatePicker::make('ended_on')->label('Bitiş')->helperText('Görev sürüyorsa boş bırakın.')->afterOrEqual('started_on'),
            TextInput::make('note')->label('Not')->maxLength(255),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('person')->reorder()->orderByRaw('ended_on IS NULL DESC')->orderByDesc('started_on'))
            ->columns([
                TextColumn::make('person.name')->label('Kişi')->searchable(),
                TextColumn::make('person.phone')->label('Telefon'),
                TextColumn::make('position')->label('Görevi')->badge(),
                TextColumn::make('started_on')->label('Başlangıç')->date('d.m.Y'),
                TextColumn::make('ended_on')->label('Bitiş')->date('d.m.Y')->placeholder('Devam ediyor'),
                IconColumn::make('active')->label('Güncel')->state(fn (OrgAssignment $record) => $record->isActive())->boolean(),
            ])
            ->filters([Filter::make('active')->label('Yalnızca güncel görevliler')->query(fn (Builder $query) => $query->active())])
            ->headerActions([CreateAction::make()->label('Görevli ekle')])
            ->recordActions([
                AssignmentActions::replace(),
                AssignmentActions::end(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
