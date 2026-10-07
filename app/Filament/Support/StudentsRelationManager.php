<?php

namespace App\Filament\Support;

use App\Exports\GroupStudentsExport;
use App\Imports\GroupStudentsImport;
use App\Models\StudentGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';

    protected static ?string $title = 'Öğrenciler';

    protected static ?string $modelLabel = 'öğrenci';

    public function form(Schema $schema): Schema
    {
        /** @var StudentGroup $group */
        $group = $this->getOwnerRecord();

        return $schema->columns(2)->components([
            TextInput::make('name')->label('Ad Soyad')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('phone')->label('Telefon')->tel()->placeholder('5XX XXX XX XX')->maxLength(20),
            TextInput::make('grade')->label('Sınıf')->maxLength(50),
            TextInput::make('school')->label($group->type->schoolLabel())->maxLength(255)->columnSpanFull(),
            TextInput::make('parent_name')->label('Veli Ad Soyad')->maxLength(255),
            TextInput::make('parent_phone')->label('Veli Telefon')->tel()->placeholder('5XX XXX XX XX')->maxLength(20),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Ad Soyad')->searchable()->sortable(),
                TextColumn::make('phone')->label('Telefon')->searchable(),
                TextColumn::make('school')->label('Okul')->searchable()->sortable(),
                TextColumn::make('grade')->label('Sınıf')->sortable(),
                TextColumn::make('parent_name')->label('Veli')->searchable(),
                TextColumn::make('parent_phone')->label('Veli Telefon')->searchable(),
            ])
            ->headerActions([
                ExcelActions::export(
                    fn () => new GroupStudentsExport($this->getOwnerRecord()->type, $this->getOwnerRecord()),
                    str($this->getOwnerRecord()->name)->slug()->toString(),
                ),
                ExcelActions::import(
                    fn () => new GroupStudentsImport($this->getOwnerRecord()->type, $this->getOwnerRecord()),
                    'Ad Soyad, Telefon, Sınıf, Okul, Veli Ad Soyad, Veli Telefon (Grup sütunu varsa yok sayılır)',
                    'öğrenci',
                ),
                CreateAction::make()->label('Öğrenci ekle'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
