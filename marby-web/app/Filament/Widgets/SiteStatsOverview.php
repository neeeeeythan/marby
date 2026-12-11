<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $products = Product::query()->count();
        $live = Product::query()->active()->count();
        $unread = Inquiry::query()->unread()->count();
        $thisWeek = Inquiry::query()->where('created_at', '>=', now()->subDays(7))->count();

        return [
            Stat::make('Total products', $products)
                ->description($live.' shown on the website')
                ->descriptionIcon(Heroicon::OutlinedEye)
                ->icon(Heroicon::OutlinedCake)
                ->url(ProductResource::getUrl()),
            Stat::make('Unread inquiries', $unread)
                ->description($thisWeek.' received in the last 7 days')
                ->descriptionIcon(Heroicon::OutlinedInbox)
                ->icon(Heroicon::OutlinedEnvelope)
                ->color($unread > 0 ? 'primary' : 'gray')
                ->url(InquiryResource::getUrl('index', ['filters' => ['is_read' => ['value' => '0']]])),
            Stat::make('Categories', Category::query()->count())
                ->description(Category::query()->active()->count().' shown on the website')
                ->icon(Heroicon::OutlinedSquares2x2),
        ];
    }
}
