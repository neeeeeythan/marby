<?php

namespace Tests\Feature;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_login_page(): void
    {
        foreach (['/admin', '/admin/products', '/admin/inquiries', '/admin/settings', '/admin/users'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }

        $this->get('/admin/login')->assertOk();
    }

    public function test_admins_can_open_every_admin_page(): void
    {
        $category = Category::query()->create(['name' => 'Bread', 'slug' => 'bread']);
        $product = Product::query()->create(['category_id' => $category->id, 'name' => 'Loaf', 'slug' => 'loaf']);
        $inquiry = Inquiry::query()->create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 'Hi', 'message' => 'Hello there']);

        $this->actingAs(User::factory()->create());

        foreach ([
            '/admin', '/admin/products', '/admin/products/create', "/admin/products/{$product->id}/edit",
            '/admin/categories', '/admin/hero-slides', '/admin/timeline-events', '/admin/faqs',
            '/admin/inquiries', "/admin/inquiries/{$inquiry->id}", '/admin/users', '/admin/settings',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_opening_an_inquiry_marks_it_as_read(): void
    {
        $inquiry = Inquiry::query()->create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 'Hi', 'message' => 'Hello there']);

        $this->actingAs(User::factory()->create())
            ->get("/admin/inquiries/{$inquiry->id}")
            ->assertOk();

        $this->assertTrue($inquiry->fresh()->is_read);
    }

    public function test_admin_can_create_a_product(): void
    {
        $category = Category::query()->create(['name' => 'Hopia', 'slug' => 'hopia']);

        $this->actingAs(User::factory()->create());

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $category->id,
                'name' => 'Hopia Ube',
                'slug' => 'hopia-ube',
                'unit' => '6 pieces',
                'price' => 65,
                'show_price' => true,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', ['slug' => 'hopia-ube', 'category_id' => $category->id, 'sort_order' => 1]);
    }
}
