<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Resources\Faqs\Pages\ManageFaqs;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static ?string $modelLabel = 'FAQ';

    protected static ?string $pluralModelLabel = 'FAQs';

    protected static ?string $navigationLabel = 'Chat FAQs';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('question')
                    ->label('Question (shown as a quick-reply button)')
                    ->required()
                    ->maxLength(200),
                Textarea::make('answer')
                    ->label('Answer')
                    ->required()
                    ->rows(4)
                    ->maxLength(2000),
                Fieldset::make('Button under the answer (optional)')
                    ->columns(2)
                    ->schema([
                        TextInput::make('link_label')
                            ->label('Button text')
                            ->placeholder('e.g. Go to Contact Form')
                            ->maxLength(60)
                            ->requiredWith('link_url'),
                        TextInput::make('link_url')
                            ->label('Button link')
                            ->placeholder('/contact, https://..., tel:... or mailto:...')
                            ->maxLength(255)
                            ->requiredWith('link_label')
                            ->regex('/^(\/|https?:\/\/|tel:|mailto:)/i')
                            ->validationMessages(['regex' => 'Start the link with /, https://, tel: or mailto:']),
                    ]),
                Toggle::make('is_active')
                    ->label('Show in the chat box')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('question')
                    ->weight('bold')
                    ->description(fn (Faq $record) => str($record->answer)->limit(90))
                    ->wrap()
                    ->searchable(),
                TextColumn::make('link_label')
                    ->label('Button')
                    ->placeholder('None')
                    ->badge(),
                ToggleColumn::make('is_active')
                    ->label('In chat'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageFaqs::route('/'),
        ];
    }
}
