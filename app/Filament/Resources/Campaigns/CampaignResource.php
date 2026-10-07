<?php

namespace App\Filament\Resources\Campaigns;

use App\Enums\CampaignAudience;
use App\Enums\CampaignStatus;
use App\Enums\Channel;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Resources\MessageTemplates\MessageTemplateResource;
use App\Jobs\SendCampaign;
use App\Models\Campaign;
use App\Models\Member;
use App\Models\MessageTemplate;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CampaignResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Campaign::class;

    protected static ?string $slug = 'toplu-mesaj';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaperAirplane;

    protected static string|UnitEnum|null $navigationGroup = 'İletişim';

    protected static ?string $modelLabel = 'toplu mesaj';

    protected static ?string $pluralModelLabel = 'Toplu SMS / E-posta';

    protected static ?int $navigationSort = 2;

    protected static function allowedRoles(): array
    {
        return [Role::Manager];
    }

    public static function canEdit($record): bool
    {
        return $record->status === CampaignStatus::Draft && parent::canEdit($record);
    }

    private static function channelIs(Get $get, Channel $channel): bool
    {
        $value = $get('channel');

        return $value === $channel || $value === $channel->value;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Mesaj')->schema([
                TextInput::make('title')->label('Kampanya adı (iç kullanım)')->required(),
                ToggleButtons::make('channel')->label('Kanal')->options(Channel::class)->inline()->default(Channel::Sms)->required()->live(),
                Select::make('template')
                    ->label('Şablondan doldur')
                    ->dehydrated(false)
                    ->options(fn (Get $get) => MessageTemplate::where('channel', $get('channel'))->pluck('name', 'id'))
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        if ($template = MessageTemplate::find($state)) {
                            $set('subject', $template->subject);
                            $set('body', $template->body);
                        }
                    }),
                TextInput::make('subject')
                    ->label('E-posta konusu')
                    ->visible(fn (Get $get) => static::channelIs($get, Channel::Email))
                    ->required(fn (Get $get) => static::channelIs($get, Channel::Email)),
                Textarea::make('body')
                    ->label('Mesaj')
                    ->rows(6)
                    ->required()
                    ->live(debounce: 500)
                    ->helperText(fn (Get $get) => MessageTemplateResource::variablesHelp()
                        .(static::channelIs($get, Channel::Sms) ? ' · '.mb_strlen((string) $get('body')).' karakter' : '')),
            ]),
            Section::make('Alıcılar')->schema([
                Select::make('audience')->label('Hedef kitle')->options(CampaignAudience::class)->default(CampaignAudience::Active)->required()->live(),
                Select::make('member_ids')
                    ->label('Üyeler')
                    ->multiple()
                    ->searchable()
                    ->getSearchResultsUsing(fn (string $search) => Member::query()
                        ->where(fn ($q) => $q->where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%")->orWhere('member_no', $search))
                        ->limit(50)->get()->mapWithKeys(fn (Member $m) => [$m->id => "{$m->member_no} - {$m->full_name}"]))
                    ->getOptionLabelsUsing(fn (array $values) => Member::whereIn('id', $values)->get()->mapWithKeys(fn (Member $m) => [$m->id => "{$m->member_no} - {$m->full_name}"]))
                    ->visible(fn (Get $get) => in_array($get('audience'), [CampaignAudience::Selected, CampaignAudience::Selected->value], true))
                    ->required(fn (Get $get) => in_array($get('audience'), [CampaignAudience::Selected, CampaignAudience::Selected->value], true))
                    ->live(),
                Text::make(function (Get $get) {
                    if (! $get('audience') || ! $get('channel')) {
                        return '';
                    }

                    $count = (new Campaign([
                        'audience' => $get('audience'),
                        'channel' => $get('channel'),
                        'member_ids' => $get('member_ids') ?? [],
                    ]))->audienceQuery()->count();

                    return "Bu ayarlarla {$count} üyeye gönderilecek (izin vermeyen ve iletişim bilgisi olmayanlar hariç).";
                }),
            ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(4)->components([
            TextEntry::make('title')->label('Kampanya')->columnSpan(2),
            TextEntry::make('channel')->label('Kanal')->badge(),
            TextEntry::make('status')->label('Durum')->badge(),
            TextEntry::make('audience')->label('Hedef kitle'),
            TextEntry::make('total')->label('Alıcı'),
            TextEntry::make('sent')->label('Gönderilen')->color('success'),
            TextEntry::make('failed')->label('Başarısız')->color('danger'),
            TextEntry::make('subject')->label('Konu')->columnSpanFull()->visible(fn (Campaign $record) => $record->channel === Channel::Email),
            TextEntry::make('body')->label('Mesaj')->columnSpanFull(),
        ]);
    }

    public static function sendAction(): Action
    {
        return Action::make('send')
            ->label('Gönder')
            ->icon(Heroicon::OutlinedPaperAirplane)
            ->color('success')
            ->visible(fn (Campaign $record) => $record->status === CampaignStatus::Draft)
            ->requiresConfirmation()
            ->modalHeading('Mesaj gönderilsin mi?')
            ->modalDescription(fn (Campaign $record) => 'Mesaj '.$record->audienceQuery()->count().' üyeye gönderilecek. Bu işlem geri alınamaz.')
            ->action(function (Campaign $record) {
                SendCampaign::dispatch($record);

                Notification::make()->title('Gönderim kuyruğa alındı.')->success()->send();
            });
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Kampanya')->searchable(),
                TextColumn::make('channel')->label('Kanal')->badge(),
                TextColumn::make('status')->label('Durum')->badge(),
                TextColumn::make('sent')->label('Gönderilen')->formatStateUsing(fn (Campaign $record) => "{$record->sent} / {$record->total}"),
                TextColumn::make('failed')->label('Hata'),
                TextColumn::make('created_at')->label('Oluşturma')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->recordActions([
                static::sendAction(),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()->visible(fn (Campaign $record) => $record->status !== CampaignStatus::Sending),
            ]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\RecipientsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCampaigns::route('/'),
            'create' => Pages\CreateCampaign::route('/create'),
            'view' => Pages\ViewCampaign::route('/{record}'),
            'edit' => Pages\EditCampaign::route('/{record}/edit'),
        ];
    }
}
