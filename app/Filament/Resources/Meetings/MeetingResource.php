<?php

namespace App\Filament\Resources\Meetings;

use App\Enums\AttendanceStatus;
use App\Enums\DecisionStatus;
use App\Enums\MeetingStatus;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Concerns\ScopedToOrgUnits;
use App\Models\DistrictBoardMember;
use App\Models\Meeting;
use App\Models\OrgUnit;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class MeetingResource extends Resource
{
    use RestrictedToRoles, ScopedToOrgUnits;

    protected static ?string $model = Meeting::class;

    protected static ?string $slug = 'toplantilar';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'İlçe Yönetimi';

    protected static ?string $modelLabel = 'toplantı';

    protected static ?string $pluralModelLabel = 'Toplantılar';

    protected static ?int $navigationSort = 4;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::UnitLead];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Toplantı')->columns(3)->schema([
                Select::make('org_unit_id')
                    ->label('Komisyon / Birim')
                    ->options(fn () => OrgUnit::selectOptions(auth()->user()))
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set, $livewire) {
                        // Yeni toplantıda davetliler birimin güncel görevlilerinden hazır gelir; kaydetmeden düzenlenebilir.
                        if ($livewire->getRecord() !== null || ! ($unit = OrgUnit::find($state))) {
                            return;
                        }

                        $set('attendees', collect(Meeting::defaultInviteeIds($unit))
                            ->mapWithKeys(fn (int $id) => [(string) Str::uuid() => ['person_id' => $id, 'status' => AttendanceStatus::Invited->value]])
                            ->all());
                    })
                    ->columnSpan(2),
                Select::make('status')->label('Durum')->options(MeetingStatus::class)->default(MeetingStatus::Planned)->required()->native(false),
                TextInput::make('title')->label('Toplantı başlığı')->required()->maxLength(255)->default('Haftalık toplantı')->columnSpan(2),
                DateTimePicker::make('held_at')
                    ->label('Tarih')
                    ->seconds(false)
                    ->default(fn () => ($date = request()->query('date'))
                        ? rescue(fn () => Carbon::parse($date)->setTime(19, 0), now(), false)
                        : now()->addDay()->setTime(19, 0))
                    ->required(),
                TextInput::make('location')->label('Yer')->maxLength(255)->columnSpan(2),
                TextInput::make('repeat_weeks')
                    ->label('Haftalık tekrar')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(52)
                    ->default(0)
                    ->suffix('hafta daha')
                    ->helperText('Örn. 4 yazarsanız aynı gün ve saatte sonraki 4 hafta için de toplantı oluşturulur.')
                    ->dehydrated(false)
                    ->visibleOn('create'),
            ]),
            Section::make('Gündem')->schema([
                Repeater::make('agendaItems')
                    ->label('')
                    ->relationship()
                    ->orderColumn('sort')
                    ->reorderable()
                    ->defaultItems(0)
                    ->addActionLabel('Gündem maddesi ekle')
                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                    ->collapsible()
                    ->columns(1)
                    ->extraItemActions([
                        Action::make('createDecision')
                            ->label('Karar oluştur')
                            ->icon(Heroicon::OutlinedCheckCircle)
                            ->color('success')
                            // Madde kaydedilmeden karara bağlanamaz; yeni eklenmiş maddelerde düğme gizli kalır.
                            ->visible(fn (array $arguments): bool => str_starts_with($arguments['item'] ?? 'record-', 'record-'))
                            ->action(function (array $arguments, Repeater $component): void {
                                $livewire = $component->getLivewire();
                                $item = $component->getRawItemState($arguments['item']);

                                $livewire->data['decisions'][(string) Str::uuid()] = [
                                    'agenda_item_id' => (int) Str::after($arguments['item'], 'record-'),
                                    'description' => $item['title'] ?? '',
                                    'assignees' => [],
                                    'status' => DecisionStatus::Pending->value,
                                ];

                                Notification::make()->title('Karar eklendi')->body('"Kararlar" bölümünde düzenleyip kaydedin.')->success()->send();
                            }),
                    ])
                    ->schema([
                        TextInput::make('title')->label('Madde')->required()->maxLength(255)->live(onBlur: true),
                        Textarea::make('detail')->label('Ayrıntı / not')->rows(2),
                    ]),
            ]),
            Section::make('Katılım')
                ->description('Davetlilere toplantıdan önce SMS (telefon yoksa e-posta) ile bildirim gider. Toplantıdan sonra katılım durumunu işaretleyin.')
                ->collapsible()
                ->schema([
                    Repeater::make('attendees')
                        ->label('')
                        ->relationship()
                        ->defaultItems(0)
                        ->addActionLabel('Katılımcı ekle')
                        ->columns(2)
                        ->schema([
                            Select::make('person_id')
                                ->label('Kişi')
                                ->options(fn () => DistrictBoardMember::query()->orderBy('name')->pluck('name', 'id'))
                                ->searchable()
                                ->required()
                                ->distinct()
                                ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                            Select::make('status')->label('Katılım')->options(AttendanceStatus::class)->default(AttendanceStatus::Invited)->required()->native(false),
                        ]),
                ]),
            Section::make('Kararlar')->schema([
                Repeater::make('decisions')
                    ->label('')
                    ->relationship()
                    ->orderColumn('sort')
                    ->defaultItems(0)
                    ->addActionLabel('Karar ekle')
                    ->itemLabel(fn (array $state): ?string => str($state['description'] ?? '')->limit(60)->toString() ?: null)
                    ->columns(3)
                    ->schema([
                        Textarea::make('description')->label('Karar')->rows(2)->required()->columnSpanFull(),
                        Select::make('agenda_item_id')
                            ->label('Gündem maddesi')
                            ->options(fn ($livewire) => $livewire->getRecord()?->agendaItems->pluck('title', 'id')->all() ?? [])
                            ->placeholder('Gündem dışı')
                            ->native(false)
                            ->columnSpanFull(),
                        Select::make('assignees')
                            ->label('Görevliler')
                            ->relationship('assignees', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->columnSpan(2),
                        DatePicker::make('due_date')->label('Son tarih'),
                        Select::make('status')->label('Durum')->options(DecisionStatus::class)->default(DecisionStatus::Pending)->required(),
                    ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('unit.parent')->withCount(['agendaItems', 'decisions', 'attendees']))
            ->defaultSort('held_at', 'desc')
            ->columns([
                TextColumn::make('held_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('title')->label('Toplantı')->searchable()->limit(50),
                TextColumn::make('unit.name')->label('Komisyon / Birim')->description(fn (Meeting $record) => $record->unit?->parent?->name)->placeholder('—'),
                TextColumn::make('status')->label('Durum')->badge()->sortable(),
                TextColumn::make('attendees_count')->label('Davetli')->badge()->color('gray')->sortable(),
                TextColumn::make('agenda_items_count')->label('Gündem')->badge()->color('gray')->sortable(),
                TextColumn::make('decisions_count')->label('Karar')->badge()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(MeetingStatus::class),
                SelectFilter::make('org_unit_id')->label('Komisyon / Birim')->options(fn () => OrgUnit::selectOptions(auth()->user()))->searchable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMeetings::route('/'),
            'create' => Pages\CreateMeeting::route('/create'),
            'edit' => Pages\EditMeeting::route('/{record}/edit'),
        ];
    }
}
