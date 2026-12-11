<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\Settings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_pages_load_with_an_empty_database(): void
    {
        foreach (['/', '/about', '/timeline', '/contact'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_pages_load_with_sample_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Our Products')->assertSee('Hopia')->assertSee('application/ld+json', false);
        $this->get('/about')->assertOk()->assertSee('Marby Food Ventures began in 1976');
        $this->get('/timeline')->assertOk()->assertSee('A neighborhood bakery opens');
        $this->get('/contact')->assertOk()->assertSee('Send us a message');
    }

    public function test_home_page_embeds_only_active_products_and_respects_show_price(): void
    {
        $category = Category::query()->create(['name' => 'Bread', 'slug' => 'bread', 'is_active' => true]);
        Product::query()->create(['category_id' => $category->id, 'name' => 'Pan de Sal', 'slug' => 'pan-de-sal', 'price' => 45, 'show_price' => true, 'is_active' => true]);
        Product::query()->create(['category_id' => $category->id, 'name' => 'Secret Loaf', 'slug' => 'secret-loaf', 'price' => 99, 'show_price' => false, 'is_active' => true]);
        Product::query()->create(['category_id' => $category->id, 'name' => 'Hidden Bun', 'slug' => 'hidden-bun', 'is_active' => false]);

        $response = $this->get('/')->assertOk();

        $response->assertSee('Pan de Sal')->assertSee(trim(json_encode('₱45.00'), '"'), false);
        $response->assertSee('Secret Loaf')->assertDontSee(trim(json_encode('₱99.00'), '"'), false)->assertDontSee('99.00');
        $response->assertDontSee('Hidden Bun');
    }

    public function test_inactive_categories_are_hidden(): void
    {
        Category::query()->create(['name' => 'Seasonal', 'slug' => 'seasonal', 'is_active' => false]);

        $this->get('/')->assertOk()->assertDontSee('Seasonal');
    }

    public function test_about_page_strips_unsafe_html(): void
    {
        Settings::put(['about_content' => '<p>Hello</p><script>alert(1)</script><img src=x onerror="alert(2)">']);

        $this->get('/about')
            ->assertOk()
            ->assertSee('Hello')
            ->assertDontSee('alert(1)', false)
            ->assertDontSee('onerror', false);
    }
}
