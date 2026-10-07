<?php

namespace App\Filament\Resources\Dues;

use App\Enums\DueStatus;
use App\Enums\Role;
use App\Filament\Actions\PayDueAction;
use App\Filament\Actions\RecordPaymentBulkAction;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\Due;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class DueResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Due::class;

    protected static ?string $slug = 'aidatlar';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptPercent;

    protected static string|UnitEnum|null $navigationGroup = 'Aidat & Ödemeler';

    protected static ?string $modelLabel = 'aidat';

    protected static ?string $pluralModelLabel = 'Aidatlar';

    protected static ?int $navigationSort = 2;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('member_id')
                ->label('Üye')
                ->relationship('member', 'first_name')
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->member_no} - {$record->full_name}")
                ->searchable(['first_name', 'last_name', 'member_no'])
                ->required()
                ->columnSpanFull(),
            TextInput::make('description')->label('Açıklama')->required(),
            TextInput::make('amount')->label('Tutar')->numeric()->prefix('₺')->required(),
            DatePicker::make('due_date')->label('Son ödeme tarihi')->required(),
            Select::make('status')->label('Durum')->options(DueStatus::class)->default(DueStatus::Pending)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('due_date', 'desc')
            ->columns([
                TextColumn::make('member.member_no')->label('Üye no')->searchable(),
                TextColumn::make('member.full_name')->label('Üye')->searchable(['first_name', 'last_name']),
                TextColumn::make('description')->label('Açıklama')->searchable(),
                TextColumn::make('amount')->label('Tutar')->money('TRY')->sortable()
                    ->summarize(Sum::make()->money('TRY')->label('Toplam')),
                TextColumn::make('due_date')->label('Son ödeme')->date('d.m.Y')->sortable(),
                TextColumn::make('status')->label('Durum')->badge(),
                TextColumn::make('paid_at')->label('Ödendi')->dateTime('d.m.Y')->placeholder('—')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(DueStatus::class)->multiple(),
                SelectFilter::make('dues_period_id')->label('Dönem')->relationship('period', 'name'),
            ])
            ->recordActions([
                PayDueAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    RecordPaymentBulkAction::make(),
                    BulkAction::make('cancel')
                        ->label('İptal et')
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records
                            ->filter(fn (Due $due) => ! $due->isPaid())
                            ->each->update(['status' => DueStatus::Cancelled]))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDues::route('/'),
        ];
    }
}
