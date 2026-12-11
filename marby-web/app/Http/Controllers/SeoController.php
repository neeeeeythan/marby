<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\Setting;
use App\Models\TimelineEvent;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $contentUpdated = collect([
            Product::query()->max('updated_at'),
            Category::query()->max('updated_at'),
            HeroSlide::query()->max('updated_at'),
            Setting::query()->max('updated_at'),
        ])->filter()->max();

        $urls = [
            ['loc' => route('home'), 'lastmod' => $contentUpdated, 'priority' => '1.0'],
            ['loc' => route('about'), 'lastmod' => Setting::query()->max('updated_at'), 'priority' => '0.8'],
            ['loc' => route('timeline'), 'lastmod' => TimelineEvent::query()->max('updated_at'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'lastmod' => Setting::query()->max('updated_at'), 'priority' => '0.7'],
        ];

        foreach (Category::query()->active()->ordered()->withMax('products', 'updated_at')->get() as $category) {
            $urls[] = [
                'loc' => route('category', $category->slug),
                'lastmod' => collect([$category->updated_at, $category->products_max_updated_at])->filter()->max(),
                'priority' => '0.9',
            ];
        }

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        // Staging and local copies must never be indexed. The admin path is not listed here on purpose
        // (robots.txt is public, so listing it would advertise it); admin pages send a noindex header instead.
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /livewire/', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
