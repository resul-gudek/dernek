<?php

namespace App\Filament\Resources\UnitReports;

use App\Enums\ReportStatus;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Concerns\ScopedToOrgUnits;
use App\Models\OrgUnit;
use App\Models\UnitReport;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class UnitReportResource extends Resource
{
    use RestrictedToRoles, ScopedToOrgUnits;

    protected static ?string $model = UnitReport::class;

    protected static ?string $slug = 'komisyon-raporlari';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'İlçe Yönetimi';

    protected static ?string $modelLabel = 'rapor';

    protected static ?string $pluralModelLabel = 'Komisyon Raporları';

    protected static ?int $navigationSort = 6;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::UnitLead];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Rapor')->columns(3)->schema([
                Select::make('org_unit_id')
                    ->label('Komisyon / Birim')
                    ->options(fn () => OrgUnit::selectOptions(auth()->user()))
                    ->searchable()
                    ->required()
                    ->columnSpan(2),
                Select::make('status')->label('Durum')->options(ReportStatus::class)->default(ReportStatus::Draft)->required()->native(false),
                DatePicker::make('period_start')->label('Rapor haftası (başlangıç)')->default(now()->startOfWeek())->required(),
                TextInput::make('title')->label('Başlık')->maxLength(255)->default('Haftalık rapor')->columnSpan(2),
            ]),
            Section::make('Rapor maddeleri')->schema([
                Repeater::make('items')
                    ->label('')
                    ->relationship()
                    ->orderColumn('sort')
                    ->itemNumbers()
                    ->defaultItems(1)
                    ->addActionLabel('Madde ekle')
                    ->schema([
                        Textarea::make('body')->label('Madde')->rows(2)->required(),
                    ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('unit.parent')->withCount('items'))
            ->defaultSort('period_start', 'desc')
            ->columns([
                TextColumn::make('period_start')->label('Hafta')->date('d.m.Y')->sortable(),
                TextColumn::make('unit.name')->label('Komisyon / Birim')->description(fn (UnitReport $record) => $record->unit->parent?->name)->searchable(),
                TextColumn::make('title')->label('Başlık')->limit(40),
                TextColumn::make('items_count')->label('Madde')->badge()->color('gray'),
                TextColumn::make('status')->label('Durum')->badge(),
                TextColumn::make('submitted_at')->label('Teslim')->dateTime('d.m.Y H:i')->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(ReportStatus::class),
                SelectFilter::make('org_unit_id')->label('Komisyon / Birim')->options(fn () => OrgUnit::selectOptions(auth()->user()))->searchable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUnitReports::route('/'),
            'create' => Pages\CreateUnitReport::route('/create'),
            'edit' => Pages\EditUnitReport::route('/{record}/edit'),
        ];
    }
}
