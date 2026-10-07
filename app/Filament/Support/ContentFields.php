<?php

namespace App\Filament\Support;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/**
 * İçerik kaynaklarında tekrar eden form alanları.
 */
class ContentFields
{
    public static function title(string $label = 'Başlık'): TextInput
    {
        return TextInput::make('title')
            ->label($label)
            ->required()
            ->maxLength(255)
            ->live(onBlur: true)
            ->afterStateUpdated(function (string $operation, ?string $state, Set $set) {
                if ($operation === 'create') {
                    $set('slug', Str::slug((string) $state, '-', 'tr'));
                }
            });
    }

    public static function slug(): TextInput
    {
        return TextInput::make('slug')
            ->label('URL (slug)')
            ->helperText('Boş bırakılırsa başlıktan üretilir.')
            ->alphaDash()
            ->unique(ignoreRecord: true)
            ->maxLength(255);
    }

    public static function richEditor(string $name = 'content', string $label = 'İçerik'): RichEditor
    {
        return RichEditor::make($name)
            ->label($label)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('editor')
            ->columnSpanFull();
    }
}
