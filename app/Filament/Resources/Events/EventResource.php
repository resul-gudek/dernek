<?php

namespace App\Filament\Resources\Events;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Support\ContentFields;
use App\Models\Event;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class EventResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Event::class;

    protected static ?string $slug = 'etkinlikler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'etkinlik';

    protected static ?string $pluralModelLabel = 'Etkinlikler';

    protected static ?int $navigationSort = 5;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make()->columnSpan(2)->schema([
                ContentFields::title('Etkinlik adı'),
                ContentFields::slug(),
                ContentFields::richEditor('description', 'Açıklama'),
            ]),
            Grid::make(1)->columnSpan(1)->schema([
                Section::make()->schema([
                    DateTimePicker::make('starts_at')->label('Başlangıç')->seconds(false)->required(),
                    DateTimePicker::make('ends_at')->label('Bitiş')->seconds(false)->after('starts_at'),
                    TextInput::make('location')->label('Yer'),
                    Toggle::make('is_published')->label('Yayında')->default(true),
                    SpatieMediaLibraryFileUpload::make('cover')->label('Afiş / görsel')->collection('cover')->image()->imageEditor(),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Etkinlik')->searchable()->limit(60),
                TextColumn::make('starts_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('location')->label('Yer'),
                IconColumn::make('is_published')->label('Yayında')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
