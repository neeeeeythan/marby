<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\TimelineEvent;
use App\Support\Settings;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $categories = Category::query()
            ->active()
            ->ordered()
            ->with('activeProducts')
            ->get();

        // Data for the product modal, embedded in the page (no API call).
        $catalog = $categories->map(fn (Category $category) => [
            'name' => $category->name,
            'slug' => $category->slug,
            'products' => $category->activeProducts->map(fn (Product $product) => [
                'name' => $product->name,
                'slug' => $product->slug,
                'unit' => $product->unit,
                'description' => $product->description,
                'ingredients' => $product->ingredients,
                'price' => $product->displayPrice(),
                'image' => $product->imageUrl(),
            ])->values(),
        ])->values();

        return view('pages.home', [
            'slides' => HeroSlide::query()->active()->ordered()->get(),
            'categories' => $categories,
            'catalog' => $catalog,
            'perSlide' => (int) config('marby.products_per_slide', 6),
        ]);
    }

    /** Crawlable page for one category: every product is in the HTML, so search engines can index it. */
    public function category(Category $category): View
    {
        abort_unless($category->is_active, 404);

        $category->load('activeProducts');

        return view('pages.category', [
            'category' => $category,
            'products' => $category->activeProducts,
            'otherCategories' => Category::query()->active()->ordered()->whereKeyNot($category->getKey())->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            // Cleaned again on output in case the setting was changed outside the admin.
            'content' => Str::sanitizeHtml((string) Settings::get('about_content', '')),
            'image' => Settings::imageUrl('about_image') ?? asset('images/about.jpg'),
        ]);
    }

    public function timeline(): View
    {
        return view('pages.timeline', [
            'events' => TimelineEvent::query()->ordered()->get(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'settings' => Settings::all(),
            'mapSrc' => Settings::mapEmbedSrc(),
        ]);
    }
}
