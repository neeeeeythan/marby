<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Support\ImageField;
use App\Filament\Support\NameAndSlug;
use App\Models\Category;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCake;

    protected static string|UnitEnum|null $navigationGroup = 'Products';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Product details')
                        ->schema([
                            Select::make('category_id')
                                ->label('Category')
                                ->relationship('category', 'name', fn ($query) => $query->orderBy('sort_order'))
                                ->required()
                                ->preload()
                                ->searchable(),
                            Grid::make(2)->schema(NameAndSlug::make('Product name')),
                            TextInput::make('unit')
                                ->label('Size / weight')
                                ->placeholder('e.g. 600 grams, 6 pieces')
                                ->maxLength(100),
                            Textarea::make('description')
                                ->rows(4)
                                ->maxLength(2000),
                            Textarea::make('ingredients')
                                ->rows(3)
                                ->maxLength(2000)
                                ->helperText('Leave empty to hide the ingredients section on the website.'),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Photo')
                        ->schema([
                            ImageField::make('image', 'products', 1200)->hiddenLabel(),
                        ]),
                    Section::make('Price')
                        ->schema([
                            TextInput::make('price')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(99999999)
                                ->step('0.01')
                                ->prefix('₱'),
                            Toggle::make('show_price')
                                ->label('Show price on the website')
                                ->default(false),
                        ]),
                    Section::make('Visibility')
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Show on the website')
                                ->default(true),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Same order as the website: by category, then by position inside the category.
            ->defaultSort(fn (Builder $query) => $query
                ->orderBy(Category::query()->select('sort_order')->whereColumn('categories.id', 'products.category_id'))
                ->orderBy('sort_order'))
            ->reorderable('sort_order')
            ->description('Tip: filter by one category before using Reorder, so you only drag products within that category.')
            ->reorderRecordsTriggerAction(fn ($action, bool $isReordering) => $action
                ->button()
                ->label($isReordering ? 'Done reordering' : 'Reorder (drag and drop)'))
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo')
                    ->disk('public')
                    ->square()
                    ->imageSize(48),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Product $record) => $record->unit),
                TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->sortable(),
                TextColumn::make('price')
                    ->money('PHP')
                    ->sortable()
                    ->placeholder('No price'),
                IconColumn::make('show_price')
                    ->label('Price shown')
                    ->boolean(),
                ToggleColumn::make('is_active')
                    ->label('On website'),
                TextColumn::make('updated_at')
                    ->label('Last changed')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->preload(),
                TernaryFilter::make('is_active')
                    ->label('On website'),
                TernaryFilter::make('show_price')
                    ->label('Price shown'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('show')
                        ->label('Show on website')
                        ->icon(Heroicon::OutlinedEye)
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => true]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('hide')
                        ->label('Hide from website')
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => false]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
