<?php

namespace App\Filament\Resources\Inquiries\Pages;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class ViewInquiry extends ViewRecord
{
    protected static string $resource = InquiryResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Opening an inquiry marks it as read.
        if (! $this->record->is_read) {
            $this->record->update(['is_read' => true]);
        }
    }

    public function getTitle(): string|Htmlable
    {
        return $this->record->subject;
    }

    protected function getHeaderActions(): array
    {
        /** @var Inquiry $inquiry */
        $inquiry = $this->record;

        return [
            Action::make('reply')
                ->label('Reply by email')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->url('mailto:'.$inquiry->email.'?subject='.rawurlencode('Re: '.$inquiry->subject)),
            InquiryResource::toggleReadAction(),
            DeleteAction::make(),
        ];
    }
}
