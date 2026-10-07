<?php

namespace App\Filament\Resources\FixedExpenses;

use App\Enums\Role;
use App\Enums\TransactionType;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\FixedExpense;
use App\Models\TransactionCategory;
use App\Services\FixedExpenseService;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class FixedExpenseResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = FixedExpense::class;

    protected static ?string $slug = 'sabit-gider-tanimlari';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPath;

    protected static string|UnitEnum|null $navigationGroup = 'Gelir & Gider';

    protected static ?string $modelLabel = 'sabit gider';

    protected static ?string $pluralModelLabel = 'Sabit Gider Tanımları';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 4;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Gider adı')->placeholder('Örn. Vakıf kirası, Elektrik')->required()->maxLength(255),
            Select::make('transaction_category_id')
                ->label('Kategori')
                ->options(fn () => TransactionCategory::where('type', TransactionType::Expense->value)->orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->required()
                ->createOptionForm([
                    TextInput::make('name')->label('Kategori adı')->required()->maxLength(100),
                ])
                ->createOptionUsing(fn (array $data) => TransactionCategory::firstOrCreate([
                    'name' => $data['name'],
                    'type' => TransactionType::Expense->value,
                ])->id),
            TextInput::make('payee')->label('Ödenecek kişi / kurum')->maxLength(255),
            TextInput::make('expected_amount')
                ->label('Aylık tahmini tutar')
                ->helperText('Fatura tutarı değişkense boş bırakabilir veya ortalama girebilirsiniz; ödeme sırasında gerçek tutar yazılır.')
                ->numeric()->prefix('₺')->minValue(0),
            TextInput::make('due_day')
                ->label('Ayın kaçıncı günü son ödeme')
                ->helperText('Ay 31 çekmiyorsa ayın son gününe çekilir.')
                ->numeric()->integer()->minValue(1)->maxValue(31)->required(),
            TextInput::make('remind_days_before')
                ->label('Kaç gün önceden hatırlat')
                ->numeric()->integer()->minValue(0)->maxValue(30)->default(3)->required(),
            Toggle::make('is_active')->label('Aktif')->default(true)->inline(false),
            Textarea::make('notes')->label('Not (abone no, IBAN vb.)')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('due_day')
            ->columns([
                TextColumn::make('name')->label('Gider')->searchable()->weight('bold'),
                TextColumn::make('category.name')->label('Kategori')->badge(),
                TextColumn::make('payee')->label('Ödenecek yer')->searchable()->placeholder('—'),
                TextColumn::make('expected_amount')->label('Tahmini tutar')->money('TRY')->placeholder('Değişken'),
                TextColumn::make('due_day')->label('Son ödeme')->formatStateUsing(fn ($state) => "Her ayın {$state}. günü")->sortable(),
                TextColumn::make('remind_days_before')->label('Hatırlatma')->formatStateUsing(fn ($state) => "{$state} gün önce"),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordActions([
                EditAction::make()->after(fn () => app(FixedExpenseService::class)->generateForMonth()),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageFixedExpenses::route('/'),
        ];
    }
}
