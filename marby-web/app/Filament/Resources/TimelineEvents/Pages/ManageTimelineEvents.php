<?php

namespace App\Filament\Resources\TimelineEvents\Pages;

use App\Filament\Resources\TimelineEvents\TimelineEventResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTimelineEvents extends ManageRecords
{
    protected static string $resource = TimelineEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
