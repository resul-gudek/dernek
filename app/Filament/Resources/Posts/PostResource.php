<?php

namespace App\Filament\Resources\Posts;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Filament\Support\ContentFields;
use App\Models\Post;
use App\Models\Tag;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class PostResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = Post::class;

    protected static ?string $slug = 'icerikler';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'içerik';

    protected static ?string $pluralModelLabel = 'Haber / Duyuru / Etkinlik';

    protected static ?int $navigationSort = 2;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make()->columnSpan(2)->schema([
                ContentFields::title(),
                ContentFields::slug(),
                Textarea::make('excerpt')->label('Özet')->rows(2)->maxLength(500),
                ContentFields::richEditor(),
            ]),
            Grid::make(1)->columnSpan(1)->schema([
                Section::make('Etkinlik bilgileri')
                    ->visible(fn (Get $get): bool => in_array(Tag::where('slug', Tag::EVENT)->value('id'), (array) $get('tags')))
                    ->schema([
                        TextInput::make('recurrence')->label('Düzenli program')->placeholder('Her Cuma, 19.30')->helperText('Haftalık gibi tekrarlayan etkinliklerde doldurun; tarih girmek zorunlu olmaz.')->live(onBlur: true),
                        DateTimePicker::make('starts_at')->label('Başlangıç')->seconds(false)->required(fn (Get $get): bool => blank($get('recurrence'))),
                        DateTimePicker::make('ends_at')->label('Bitiş')->seconds(false)->after('starts_at'),
                        TextInput::make('location')->label('Yer'),
                    ]),
                Section::make()->schema([
                    Toggle::make('is_published')->label('Yayında')->default(true),
                    Toggle::make('is_featured')->label('Manşette göster'),
                    DateTimePicker::make('published_at')->label('Yayın tarihi')->default(now()),
                    Select::make('tags')
                        ->label('Etiketler')
                        ->helperText('Haber, Duyuru veya Etkinlik etiketi içeriğin hangi sayfada görüneceğini belirler.')
                        ->relationship('tags', 'name')
                        ->multiple()
                        ->preload()
                        ->required()
                        ->live()
                        ->createOptionForm([TextInput::make('name')->label('Etiket adı')->required()]),
                    SpatieMediaLibraryFileUpload::make('cover')->label('Kapak görseli')->collection('cover')->image()->imageEditor(),
                    SpatieMediaLibraryFileUpload::make('gallery')->label('Fotoğraf galerisi')->collection('gallery')->multiple()->reorderable()->image(),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')->label('')->collection('cover')->square(),
                TextColumn::make('title')->label('Başlık')->searchable()->limit(60),
                TextColumn::make('tags.name')->label('Etiketler')->badge(),
                TextColumn::make('starts_at')->label('Etkinlik tarihi')->dateTime('d.m.Y H:i')->sortable()->placeholder(fn (Post $record): string => $record->recurrence ?: '-'),
                IconColumn::make('is_published')->label('Yayında')->boolean(),
                IconColumn::make('is_featured')->label('Manşet')->boolean(),
                TextColumn::make('published_at')->label('Yayın')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('tags')->label('Etiket')->relationship('tags', 'name')->multiple()->preload(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
