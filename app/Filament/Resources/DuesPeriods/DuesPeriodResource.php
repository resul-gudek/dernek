<?php

namespace App\Filament\Resources\DuesPeriods;

use App\Enums\DueStatus;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\DuesPeriod;
use App\Services\DuesService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DuesPeriodResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = DuesPeriod::class;

    protected static ?string $slug = 'aidat-donemleri';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Aidat & Ödemeler';

    protected static ?string $modelLabel = 'aidat dönemi';

    protected static ?string $pluralModelLabel = 'Aidat Dönemleri';

    protected static ?int $navigationSort = 1;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Dönem adı')->placeholder('2026 Yıllık Aidat')->required()->columnSpanFull(),
            TextInput::make('year')->label('Yıl')->numeric()->default(now()->year)->required(),
            Select::make('month')
                ->label('Ay (aylık aidatsa)')
                ->options(collect(range(1, 12))->mapWithKeys(fn ($m) => [$m => now()->setMonth($m)->translatedFormat('F')])),
            TextInput::make('amount')->label('Tutar')->numeric()->prefix('₺')->required(),
            DatePicker::make('due_date')->label('Son ödeme tarihi')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('due_date', 'desc')
            ->modifyQueryUsing(fn ($query) => $query
                ->withCount('dues')
                ->withCount(['dues as paid_count' => fn ($q) => $q->where('status', DueStatus::Paid)]))
            ->columns([
                TextColumn::make('name')->label('Dönem')->searchable(),
                TextColumn::make('amount')->label('Tutar')->money('TRY'),
                TextColumn::make('due_date')->label('Son ödeme')->date('d.m.Y')->sortable(),
                TextColumn::make('dues_count')->label('Borçlandırılan'),
                TextColumn::make('paid_count')->label('Ödeyen'),
            ])
            ->recordActions([
                Action::make('generate')
                    ->label('Aktif Üyeleri Borçlandır')
                    ->icon(Heroicon::OutlinedUserGroup)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalDescription('Bu dönem için borcu olmayan tüm aktif üyelere aidat borcu oluşturulacak.')
                    ->action(function (DuesPeriod $record) {
                        $count = app(DuesService::class)->generateForPeriod($record);

                        Notification::make()->title("{$count} üyeye aidat borcu oluşturuldu.")->success()->send();
                    }),
                EditAction::make(),
                DeleteAction::make()->visible(fn (DuesPeriod $record) => $record->dues()->doesntExist()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDuesPeriods::route('/'),
        ];
    }
}
