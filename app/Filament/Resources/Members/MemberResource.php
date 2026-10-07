<?php

namespace App\Filament\Resources\Members;

use App\Enums\DueStatus;
use App\Enums\MemberStatus;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Members\Pages\ListMembers;
use App\Filament\Resources\Members\RelationManagers\DuesRelationManager;
use App\Filament\Resources\Members\RelationManagers\PaymentsRelationManager;
use App\Models\Member;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class MemberResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Member::class;

    protected static ?string $slug = 'uyeler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Üyelik';

    protected static ?string $modelLabel = 'üye';

    protected static ?string $pluralModelLabel = 'Üyeler';

    protected static ?string $recordTitleAttribute = 'full_name';

    protected static ?int $navigationSort = 1;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Accountant];
    }

    public static function getNavigationBadge(): ?string
    {
        $candidates = Member::where('status', MemberStatus::Candidate)->count();

        return $candidates ? (string) $candidates : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Onay bekleyen başvurular';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kimlik Bilgileri')
                    ->columns(2)
                    ->schema([
                        TextInput::make('first_name')->label('Ad')->required()->maxLength(100),
                        TextInput::make('last_name')->label('Soyad')->required()->maxLength(100),
                        DatePicker::make('birth_date')->label('Doğum tarihi'),
                        Select::make('gender')->label('Cinsiyet')->options(['female' => 'Kadın', 'male' => 'Erkek']),
                        TextInput::make('occupation')->label('Meslek'),
                    ]),
                Section::make('İletişim')
                    ->columns(2)
                    ->schema([
                        TextInput::make('phone')->label('Cep telefonu')->tel()->placeholder('5XX XXX XX XX'),
                        TextInput::make('email')->label('E-posta')->email()->unique(ignoreRecord: true),
                        TextInput::make('city')->label('İl'),
                        TextInput::make('district')->label('İlçe'),
                        Textarea::make('address')->label('Adres')->columnSpanFull(),
                    ]),
                Section::make('Üyelik')
                    ->columns(3)
                    ->schema([
                        TextInput::make('member_no')
                            ->label('Üye no')
                            ->placeholder('Otomatik')
                            ->unique(ignoreRecord: true),
                        Select::make('status')
                            ->label('Durum')
                            ->options(MemberStatus::class)
                            ->default(MemberStatus::Active)
                            ->required(),
                        DatePicker::make('joined_at')->label('Üyelik tarihi')->default(today()),
                        Toggle::make('dues_tracking')
                            ->label('Aidat takibi aktif')
                            ->helperText('Kapalıysa toplu aidat borçlandırmasına dahil edilmez.')
                            ->default(true)
                            ->live(),
                        TextInput::make('monthly_dues_amount')
                            ->label('Aylık aidat tutarı')
                            ->numeric()
                            ->prefix('₺')
                            ->minValue(0)
                            ->visible(fn (Get $get) => $get('dues_tracking')),
                        Toggle::make('sms_opt_in')->label('SMS almak istiyor')->default(true),
                        Toggle::make('email_opt_in')->label('E-posta almak istiyor')->default(true),
                        TextInput::make('kvkk_accepted_at')
                            ->label('KVKK onay tarihi')
                            ->disabled()
                            ->dehydrated(false)
                            ->formatStateUsing(fn (?Member $record) => $record?->kvkk_accepted_at?->format('d.m.Y H:i')),
                        Textarea::make('notes')->label('Notlar')->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withSum(['dues as debt' => fn (Builder $q) => $q->whereIn('status', DueStatus::unpaid())], 'amount'))
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('member_no')->label('Üye no')->searchable()->sortable(),
                TextColumn::make('full_name')
                    ->label('Ad Soyad')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(['first_name', 'last_name']),
                TextColumn::make('phone')->label('Telefon')->searchable(),
                TextColumn::make('email')->label('E-posta')->searchable()->toggleable(),
                TextColumn::make('status')->label('Durum')->badge()->sortable(),
                IconColumn::make('dues_tracking')->label('Aidat takibi')->boolean()->toggleable(),
                TextColumn::make('monthly_dues_amount')->label('Aylık aidat')->money('TRY')->placeholder('—')->toggleable(),
                TextColumn::make('debt')
                    ->label('Borç')
                    ->money('TRY')
                    ->sortable()
                    ->color(fn ($state) => $state > 0 ? 'danger' : null)
                    ->placeholder('—'),
                TextColumn::make('joined_at')->label('Üyelik')->date('d.m.Y')->sortable()->toggleable(),
                TextColumn::make('city')->label('İl')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(MemberStatus::class)->multiple(),
                TernaryFilter::make('dues_tracking')->label('Aidat takibi'),
                Filter::make('has_debt')
                    ->label('Borcu olanlar')
                    ->query(fn (Builder $query) => $query->whereHas('dues', fn (Builder $q) => $q->whereIn('status', DueStatus::unpaid()))),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    MemberActions::duesPlan(),
                    MemberActions::approve(),
                    MemberActions::invite(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('changeStatus')
                        ->label('Durum değiştir')
                        ->icon(Heroicon::OutlinedArrowPath)
                        ->schema([
                            Select::make('status')->label('Yeni durum')->options(MemberStatus::class)->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['status' => $data['status']]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            DuesRelationManager::class,
            PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembers::route('/'),
            'create' => CreateMember::route('/create'),
            'edit' => EditMember::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['first_name', 'last_name', 'member_no', 'phone', 'email'];
    }
}
