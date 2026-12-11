<?php

namespace App\Filament\Resources\Inquiries;

use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Filament\Resources\Inquiries\Pages\ViewInquiry;
use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static ?string $navigationLabel = 'Inquiries';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static string|UnitEnum|null $navigationGroup = 'Messages';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'subject';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $unread = Inquiry::query()->unread()->count();

        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Unread inquiries';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Message')
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        TextEntry::make('subject')
                            ->weight('bold')
                            ->size('lg'),
                        TextEntry::make('message')
                            ->hiddenLabel()
                            ->prose()
                            ->extraAttributes(['class' => 'whitespace-pre-line']),
                    ]),
                Section::make('From')
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email')
                            ->url(fn (Inquiry $record) => 'mailto:'.$record->email)
                            ->copyable(),
                        TextEntry::make('phone')
                            ->placeholder('Not given')
                            ->url(fn (Inquiry $record) => $record->phone ? 'tel:'.preg_replace('/[^0-9+]/', '', $record->phone) : null)
                            ->copyable(),
                        TextEntry::make('created_at')
                            ->label('Received')
                            ->dateTime('M j, Y g:i A', config('marby.timezone')),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (Inquiry $record) => static::getUrl('view', ['record' => $record]))
            ->columns([
                IconColumn::make('is_read')
                    ->label('')
                    ->icon(fn (bool $state) => $state ? Heroicon::OutlinedEnvelopeOpen : Heroicon::Envelope)
                    ->color(fn (bool $state) => $state ? 'gray' : 'primary')
                    ->tooltip(fn (bool $state) => $state ? 'Read' : 'Unread'),
                TextColumn::make('name')
                    ->searchable()
                    ->weight(fn (Inquiry $record) => $record->is_read ? null : 'bold')
                    ->description(fn (Inquiry $record) => $record->email),
                TextColumn::make('subject')
                    ->searchable()
                    ->weight(fn (Inquiry $record) => $record->is_read ? null : 'bold')
                    ->description(fn (Inquiry $record) => str($record->message)->limit(70))
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since(config('marby.timezone'))
                    ->dateTimeTooltip('M j, Y g:i A', config('marby.timezone'))
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_read')
                    ->label('Status')
                    ->trueLabel('Read')
                    ->falseLabel('Unread')
                    ->placeholder('All'),
            ])
            ->recordActions([
                ViewAction::make(),
                static::toggleReadAction(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markRead')
                        ->label('Mark as read')
                        ->icon(Heroicon::OutlinedEnvelopeOpen)
                        ->action(fn (Collection $records) => $records->each->update(['is_read' => true]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('markUnread')
                        ->label('Mark as unread')
                        ->icon(Heroicon::OutlinedEnvelope)
                        ->action(fn (Collection $records) => $records->each->update(['is_read' => false]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function toggleReadAction(): Action
    {
        return Action::make('toggleRead')
            ->label(fn (Inquiry $record) => $record->is_read ? 'Mark unread' : 'Mark read')
            ->icon(fn (Inquiry $record) => $record->is_read ? Heroicon::OutlinedEnvelope : Heroicon::OutlinedEnvelopeOpen)
            ->color('gray')
            ->action(fn (Inquiry $record) => $record->update(['is_read' => ! $record->is_read]));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInquiries::route('/'),
            'view' => ViewInquiry::route('/{record}'),
        ];
    }
}
