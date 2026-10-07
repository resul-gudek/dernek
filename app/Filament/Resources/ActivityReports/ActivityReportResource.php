<?php

namespace App\Filament\Resources\ActivityReports;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\ActivityReport;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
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

class ActivityReportResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = ActivityReport::class;

    protected static ?string $slug = 'faaliyet-raporlari';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?string $modelLabel = 'faaliyet raporu';

    protected static ?string $pluralModelLabel = 'Faaliyet Raporları';

    protected static ?int $navigationSort = 7;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Başlık')->required(),
            TextInput::make('year')->label('Yıl')->numeric()->default(now()->year)->required(),
            Textarea::make('description')->label('Açıklama')->columnSpanFull(),
            SpatieMediaLibraryFileUpload::make('file')
                ->label('PDF dosyası')
                ->collection('file')
                ->acceptedFileTypes(['application/pdf'])
                ->required()
                ->columnSpanFull(),
            Toggle::make('is_published')->label('Yayında')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                TextColumn::make('year')->label('Yıl')->sortable(),
                TextColumn::make('title')->label('Başlık')->searchable(),
                IconColumn::make('is_published')->label('Yayında')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageActivityReports::route('/'),
        ];
    }
}
