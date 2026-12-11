<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_public_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('about').'</loc>', false)
            ->assertSee('<loc>'.route('contact').'</loc>', false);
    }

    public function test_robots_points_to_sitemap_on_production_without_naming_the_admin(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'))
            ->assertDontSee('admin')
            ->assertDontSee("Disallow: /\n", false);
    }

    public function test_non_production_sites_block_all_crawlers(): void
    {
        $this->get('/robots.txt')->assertSee("Disallow: /\n", false);
        $this->get('/')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_production_pages_are_indexable_with_full_meta(): void
    {
        $this->app['env'] = 'production';

        $this->get('/about')
            ->assertSee('<meta name="robots" content="index, follow, max-image-preview:large">', false)
            ->assertSee('<link rel="canonical" href="'.route('about').'">', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/og-image.jpg').'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('"@type":"Bakery"', false);
    }

    public function test_category_pages_are_crawlable_and_listed_in_the_sitemap(): void
    {
        $bread = Category::query()->create(['name' => 'Bread', 'slug' => 'bread']);
        Product::query()->create(['category_id' => $bread->id, 'name' => 'Pan de Sal', 'slug' => 'pan-de-sal', 'price' => 5, 'show_price' => true]);
        Product::query()->create(['category_id' => $bread->id, 'name' => 'Hidden Loaf', 'slug' => 'hidden-loaf', 'is_active' => false]);
        Category::query()->create(['name' => 'Secret', 'slug' => 'secret', 'is_active' => false]);

        $this->get('/products/bread')
            ->assertOk()
            ->assertSee('<h1', false)
            ->assertSee('Pan de Sal')
            ->assertDontSee('Hidden Loaf')
            ->assertSee('"@type":"ItemList"', false)
            ->assertSee('"priceCurrency":"PHP"', false);

        $this->get('/products/secret')->assertNotFound();
        $this->get('/products/nope')->assertNotFound();

        $this->get('/')->assertSee('href="'.route('category', 'bread').'"', false);

        $this->get('/sitemap.xml')
            ->assertSee('<loc>'.route('category', 'bread').'</loc>', false)
            ->assertDontSee(route('category', 'secret'));
    }

    public function test_missing_pages_show_the_branded_404(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('This page is out of the oven');
    }

    public function test_pages_use_seo_settings(): void
    {
        Settings::put(['seo' => [
            'home' => ['title' => 'Custom Home Title', 'description' => 'Custom home description'],
            'about' => ['title' => 'Custom About Title', 'description' => ''],
            'timeline' => ['title' => '', 'description' => ''],
            'contact' => ['title' => '', 'description' => ''],
        ]]);

        $this->get('/')
            ->assertSee('<title>Custom Home Title</title>', false)
            ->assertSee('<meta name="description" content="Custom home description">', false)
            ->assertSee('<meta property="og:title" content="Custom Home Title">', false);

        $this->get('/about')->assertSee('<title>Custom About Title</title>', false);
    }

    public function test_map_embed_only_allows_google_maps(): void
    {
        Settings::put(['map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=abc" width="600"></iframe>']);
        $this->assertSame('https://www.google.com/maps/embed?pb=abc', Settings::mapEmbedSrc());

        Settings::put(['map_embed' => '<iframe src="https://evil.example/maps/embed"></iframe>']);
        $this->assertNull(Settings::mapEmbedSrc());

        Settings::put(['map_embed' => 'javascript:alert(1)']);
        $this->assertNull(Settings::mapEmbedSrc());
    }
}
