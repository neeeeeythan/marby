<?php

namespace App\Filament\Resources\TimelineEvents;

use App\Filament\Resources\TimelineEvents\Pages\ManageTimelineEvents;
use App\Filament\Support\ImageField;
use App\Models\TimelineEvent;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class TimelineEventResource extends Resource
{
    protected static ?string $model = TimelineEvent::class;

    protected static ?string $modelLabel = 'timeline milestone';

    protected static ?string $navigationLabel = 'Company Timeline';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('year')
                    ->required()
                    ->maxLength(20)
                    ->placeholder('e.g. 1976'),
                TextInput::make('title')
                    ->required()
                    ->maxLength(200),
                Textarea::make('description')
                    ->rows(4)
                    ->maxLength(2000),
                ImageField::make('image', 'timeline', 1400)
                    ->label('Photo (optional)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('year')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('title')
                    ->weight('bold')
                    ->description(fn (TimelineEvent $record) => str($record->description)->limit(80))
                    ->wrap()
                    ->searchable(),
                ImageColumn::make('image')
                    ->label('Photo')
                    ->disk('public')
                    ->imageHeight(48),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTimelineEvents::route('/'),
        ];
    }
}
