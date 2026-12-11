<?php

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/** Name field that fills in the web-address slug automatically. */
class NameAndSlug
{
    /** @return array<TextInput> */
    public static function make(string $nameLabel = 'Name'): array
    {
        return [
            TextInput::make('name')
                ->label($nameLabel)
                ->required()
                ->maxLength(150)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Set $set, Get $get, ?string $state, string $operation) {
                    if ($operation === 'create' || blank($get('slug'))) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            TextInput::make('slug')
                ->label('Web address name')
                ->helperText('Filled in automatically. Lowercase letters, numbers and dashes only.')
                ->required()
                ->maxLength(160)
                ->alphaDash()
                ->unique(ignoreRecord: true),
        ];
    }
}
