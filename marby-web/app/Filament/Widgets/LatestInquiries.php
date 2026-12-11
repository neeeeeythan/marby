<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestInquiries extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest inquiries';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Inquiry::query()->latest()->limit(5))
            ->paginated(false)
            ->recordUrl(fn (Inquiry $record) => InquiryResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('No inquiries yet')
            ->emptyStateDescription('Messages from the website contact form will appear here.')
            ->columns([
                IconColumn::make('is_read')
                    ->label('')
                    ->icon(fn (bool $state) => $state ? Heroicon::OutlinedEnvelopeOpen : Heroicon::Envelope)
                    ->color(fn (bool $state) => $state ? 'gray' : 'primary'),
                TextColumn::make('name')
                    ->weight(fn (Inquiry $record) => $record->is_read ? null : 'bold')
                    ->description(fn (Inquiry $record) => $record->email),
                TextColumn::make('subject')
                    ->limit(60),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since(config('marby.timezone')),
            ])
            ->headerActions([
                Action::make('all')
                    ->label('View all inquiries')
                    ->link()
                    ->url(InquiryResource::getUrl()),
            ]);
    }
}
