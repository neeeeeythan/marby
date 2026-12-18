<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Inquiries\InquiryResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Inquiry;
use Filament\Widgets\Widget;

/** Red banner at the top of the dashboard: greeting plus shortcuts to the most common tasks. */
class WelcomeBanner extends Widget
{
    protected static ?int $sort = 0;

    protected string $view = 'filament.widgets.welcome-banner';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'name' => str(auth()->user()?->name ?? 'there')->before(' ')->toString(),
            'unread' => Inquiry::query()->unread()->count(),
            'links' => [
                'newProduct' => ProductResource::getUrl('create'),
                'inquiries' => InquiryResource::getUrl(),
                'settings' => ManageSettings::getUrl(),
                'website' => url('/'),
            ],
        ];
    }
}
