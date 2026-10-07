<?php

namespace App\Filament\Resources\MessageTemplates;

use App\Enums\Channel;
use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\MessageTemplate;
use App\Services\MessageRenderer;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class MessageTemplateResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = MessageTemplate::class;

    protected static ?string $slug = 'mesaj-sablonlari';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static string|UnitEnum|null $navigationGroup = 'İletişim';

    protected static ?string $modelLabel = 'mesaj şablonu';

    protected static ?string $pluralModelLabel = 'Mesaj Şablonları';

    protected static ?int $navigationSort = 3;

    protected static function allowedRoles(): array
    {
        return [Role::Manager];
    }

    public static function variablesHelp(): string
    {
        return 'Kullanılabilir değişkenler: '.implode(', ', array_keys(MessageRenderer::VARIABLES));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')->label('Şablon adı')->required(),
            ToggleButtons::make('channel')->label('Kanal')->options(Channel::class)->inline()->default(Channel::Sms)->required()->live(),
            TextInput::make('subject')->label('E-posta konusu')->visible(fn (Get $get) => $get('channel') === Channel::Email || $get('channel') === Channel::Email->value),
            Textarea::make('body')->label('Mesaj')->rows(6)->required()->helperText(static::variablesHelp()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Şablon')->searchable(),
                TextColumn::make('channel')->label('Kanal')->badge(),
                TextColumn::make('body')->label('Mesaj')->limit(80),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageMessageTemplates::route('/'),
        ];
    }
}
