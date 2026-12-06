<?php

namespace App\Filament\Resources\VolunteerApplications;

use App\Enums\Role;
use App\Filament\Concerns\RestrictedToRoles;
use App\Models\VolunteerApplication;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class VolunteerApplicationResource extends Resource
{
    use RestrictedToRoles;

    protected static ?string $model = VolunteerApplication::class;

    protected static ?string $slug = 'gonullu-basvurulari';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHandRaised;

    protected static string|UnitEnum|null $navigationGroup = 'İletişim';

    protected static ?string $modelLabel = 'gönüllü başvurusu';

    protected static ?string $pluralModelLabel = 'Gönüllü Başvuruları';

    protected static ?int $navigationSort = 2;

    protected static function allowedRoles(): array
    {
        return [Role::Manager, Role::Editor];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $unread = VolunteerApplication::whereNull('read_at')->count();

        return $unread ? (string) $unread : null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('name')->label('Ad Soyad'),
            TextEntry::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i'),
            TextEntry::make('phone')->label('Cep Telefonu')->copyable(),
            TextEntry::make('email')->label('E-posta')->placeholder('—')->copyable(),
            TextEntry::make('level')->label('Kademe')->placeholder('Ön başvuru (aranacak)'),
            TextEntry::make('city')->label('İl / İlçe')->placeholder('—')->formatStateUsing(fn ($state, VolunteerApplication $record) => $state.($record->district ? ' / '.$record->district : '')),
            TextEntry::make('interest')->label('İlgi Alanı')->placeholder('—')->columnSpanFull(),
            TextEntry::make('message')->label('Eklemek İstedikleri')->placeholder('—')->columnSpanFull()->prose(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')->label('')->boolean()
                    ->trueIcon(Heroicon::OutlinedEnvelopeOpen)->falseIcon(Heroicon::Envelope)
                    ->trueColor('gray')->falseColor('primary'),
                TextColumn::make('name')->label('Ad Soyad')->searchable()->weight(fn (VolunteerApplication $record) => $record->read_at ? null : 'bold'),
                TextColumn::make('phone')->label('Telefon')->searchable(),
                TextColumn::make('level')->label('Kademe')->badge()->placeholder('Ön başvuru'),
                TextColumn::make('city')->label('İl')->placeholder('—')->searchable()->sortable(),
                TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')->label('Okundu')->nullable(),
                SelectFilter::make('level')->label('Kademe')->options(array_combine(VolunteerApplication::LEVELS, VolunteerApplication::LEVELS)),
            ])
            ->recordActions([
                ViewAction::make()->after(fn (VolunteerApplication $record) => $record->read_at ?? $record->update(['read_at' => now()])),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageVolunteerApplications::route('/'),
        ];
    }
}
