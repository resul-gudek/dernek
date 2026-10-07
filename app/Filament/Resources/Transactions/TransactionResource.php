<?php

namespace App\Filament\Resources\Transactions;

use App\Enums\Role;
use App\Enums\TransactionType;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use UnitEnum;

class TransactionResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Transaction::class;

    protected static ?string $slug = 'gelir-gider';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static string|UnitEnum|null $navigationGroup = 'Gelir & Gider';

    protected static ?string $modelLabel = 'kayıt';

    protected static ?string $pluralModelLabel = 'Gelir / Gider';

    protected static ?int $navigationSort = 1;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('type')
                ->label('Tür')
                ->options(TransactionType::class)
                ->default(TransactionType::Income)
                ->required()
                ->live()
                ->afterStateUpdated(fn (Set $set) => $set('transaction_category_id', null)),
            Select::make('transaction_category_id')
                ->label('Kategori')
                ->options(fn (Get $get) => TransactionCategory::where('type', $get('type') ?: TransactionType::Income->value)
                    ->orderBy('name')
                    ->pluck('name', 'id'))
                ->searchable()
                ->required()
                ->createOptionForm([
                    TextInput::make('name')->label('Kategori adı')->required()->maxLength(100),
                ])
                ->createOptionUsing(fn (array $data, Get $get) => TransactionCategory::create([
                    'name' => $data['name'],
                    'type' => $get('type') ?: TransactionType::Income->value,
                ])->id),
            DatePicker::make('date')->label('Tarih')->default(today())->required(),
            TextInput::make('amount')->label('Tutar')->numeric()->prefix('₺')->minValue(0.01)->required(),
            TextInput::make('handed_by')->label('Teslim eden'),
            TextInput::make('received_by')->label('Teslim alan'),
            TextInput::make('description')->label('Açıklama')->maxLength(255)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['category', 'creator', 'updater']))
            ->defaultSort(fn (Builder $query) => $query->orderByDesc('date')->orderByDesc('id'))
            ->columns([
                TextColumn::make('date')->label('Tarih')->date('d.m.Y')->sortable(),
                TextColumn::make('type')->label('Tür')->badge(),
                TextColumn::make('category.name')->label('Kategori')->searchable(),
                TextColumn::make('description')->label('Açıklama')->searchable()->wrap(),
                TextColumn::make('amount')
                    ->label('Tutar')
                    ->money('TRY')
                    ->sortable()
                    ->color(fn (Transaction $record) => $record->type->getColor())
                    ->summarize([
                        self::totalFor('Gelir', TransactionType::Income),
                        self::totalFor('Gider', TransactionType::Expense),
                        Summarizer::make('net')
                            ->label('Net')
                            ->using(fn (QueryBuilder $query) => (clone $query)->where('type', 'income')->sum('amount')
                                - (clone $query)->where('type', 'expense')->sum('amount'))
                            ->money('TRY'),
                    ]),
                TextColumn::make('handed_by')->label('Teslim eden')->searchable()->placeholder('—'),
                TextColumn::make('received_by')->label('Teslim alan')->searchable()->placeholder('—'),
                TextColumn::make('creator.name')->label('Kaydeden')->placeholder('Sistem')->toggleable(),
                TextColumn::make('created_at')->label('Kayıt zamanı')->dateTime('d.m.Y H:i')->sortable()->toggleable(),
                TextColumn::make('updater.name')->label('Son düzenleyen')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->label('Son düzenleme')->dateTime('d.m.Y H:i')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')->label('Tür')->options(TransactionType::class),
                SelectFilter::make('transaction_category_id')->label('Kategori')->relationship('category', 'name'),
                Filter::make('date')
                    ->label('Tarih aralığı')
                    ->schema([
                        DatePicker::make('from')->label('Başlangıç'),
                        DatePicker::make('until')->label('Bitiş'),
                    ])
                    ->columns(2)
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn (Builder $q, $d) => $q->whereDate('date', '>=', $d))
                        ->when($data['until'] ?? null, fn (Builder $q, $d) => $q->whereDate('date', '<=', $d))),
            ])
            ->recordActions([
                EditAction::make()->hidden(fn (Transaction $record) => $record->isAutomatic()),
                DeleteAction::make()->hidden(fn (Transaction $record) => $record->isAutomatic()),
            ]);
    }

    private static function totalFor(string $label, TransactionType $type): Summarizer
    {
        return Summarizer::make('total_'.$type->value)
            ->label($label)
            ->using(fn (QueryBuilder $query) => (clone $query)->where('type', $type->value)->sum('amount'))
            ->money('TRY');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTransactions::route('/'),
        ];
    }
}
