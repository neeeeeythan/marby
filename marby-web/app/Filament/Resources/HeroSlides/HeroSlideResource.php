<?php

namespace App\Filament\Resources\HeroSlides;

use App\Filament\Resources\HeroSlides\Pages\ManageHeroSlides;
use App\Filament\Support\ImageField;
use App\Models\HeroSlide;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class HeroSlideResource extends Resource
{
    protected static ?string $model = HeroSlide::class;

    protected static ?string $modelLabel = 'homepage slide';

    protected static ?string $navigationLabel = 'Homepage Slides';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'alt_text';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                ImageField::make('image', 'hero', 1920)
                    ->label('Slide photo')
                    ->required()
                    ->helperText('Landscape photos look best (about 1600 × 1200 px). Large photos are resized automatically.'),
                TextInput::make('alt_text')
                    ->label('Photo description')
                    ->helperText('Describe the photo in a few words, for visitors who use screen readers and for Google.')
                    ->required()
                    ->maxLength(200),
                TextInput::make('link_url')
                    ->label('Link when clicked (optional)')
                    ->placeholder('/contact or https://...')
                    ->maxLength(255)
                    ->regex('/^(\/|https?:\/\/)/i')
                    ->validationMessages(['regex' => 'Start the link with / (a page on this site) or https://']),
                Toggle::make('is_active')
                    ->label('Show on the website')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo')
                    ->disk('public')
                    ->imageHeight(56),
                TextColumn::make('alt_text')
                    ->label('Description')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('link_url')
                    ->label('Link')
                    ->placeholder('No link')
                    ->limit(40),
                ToggleColumn::make('is_active')
                    ->label('On website'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageHeroSlides::route('/'),
        ];
    }
}
