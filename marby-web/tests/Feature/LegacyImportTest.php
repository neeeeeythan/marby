<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LegacyImportTest extends TestCase
{
    use RefreshDatabase;

    private string $imageDir;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // A throwaway in-memory "old site" database.
        config(['database.connections.legacy' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        DB::purge('legacy');

        Schema::connection('legacy')->create('products', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('unit')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->text('ingredients')->nullable();
            $table->string('image')->nullable();
        });

        DB::connection('legacy')->table('products')->insert([
            ['id' => 10, 'name' => 'Pan de Sal', 'category' => 'BREAD', 'unit' => '10 pcs', 'price' => 45, 'ingredients' => 'Flour, yeast', 'image' => 'img/pandesal.jpg'],
            ['id' => 11, 'name' => 'Hopia Ube', 'category' => 'HOPIA', 'unit' => '6 pcs', 'price' => 65, 'ingredients' => '', 'image' => 'HOPIA-UBE.PNG'],
            ['id' => 12, 'name' => 'Pan de Sal', 'category' => 'BREAD', 'unit' => '20 pcs', 'price' => 85, 'ingredients' => null, 'image' => 'missing.jpg'],
            ['id' => 13, 'name' => 'Squid Balls', 'category' => 'FROZEN GOODS', 'unit' => '200g', 'price' => null, 'ingredients' => null, 'image' => null],
            ['id' => 14, 'name' => '   ', 'category' => 'BREAD', 'unit' => null, 'price' => null, 'ingredients' => null, 'image' => null],
        ]);

        // Old /img/ folder with two real images.
        $this->imageDir = storage_path('framework/testing/legacy-img-'.uniqid());
        File::ensureDirectoryExists($this->imageDir);
        $this->makeImage($this->imageDir.'/pandesal.jpg', 2400, 1800);
        $this->makeImage($this->imageDir.'/hopia-ube.png', 800, 800);

        config(['legacy.images_path' => $this->imageDir]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->imageDir);
        parent::tearDown();
    }

    public function test_imports_products_categories_and_images(): void
    {
        Category::query()->create(['name' => 'Bread', 'slug' => 'bread']);

        $this->artisan('marby:import-legacy')->assertSuccessful();

        $this->assertSame(4, Product::query()->count(), 'blank-name row is skipped');

        $pandesal = Product::query()->where('legacy_id', 10)->first();
        $this->assertSame('Pan de Sal', $pandesal->name);
        $this->assertSame('pan-de-sal', $pandesal->slug);
        $this->assertSame('bread', $pandesal->category->slug);
        $this->assertSame('45.00', $pandesal->price);
        $this->assertFalse($pandesal->show_price);
        $this->assertSame('products/legacy-10.webp', $pandesal->image);
        Storage::disk('public')->assertExists('products/legacy-10.webp');
        [$w] = getimagesizefromstring(Storage::disk('public')->get('products/legacy-10.webp'));
        $this->assertSame(1200, $w, 'large images are scaled down');

        // Case-insensitive file match, empty ingredients stored as null.
        $ube = Product::query()->where('legacy_id', 11)->first();
        $this->assertSame('products/legacy-11.webp', $ube->image);
        $this->assertNull($ube->ingredients);

        // Duplicate name gets a unique slug; missing image is tolerated.
        $this->assertSame('pan-de-sal-12', Product::query()->where('legacy_id', 12)->value('slug'));
        $this->assertNull(Product::query()->where('legacy_id', 12)->value('image'));

        // Categories: existing one reused, missing ones created.
        $this->assertSame(1, Category::query()->where('slug', 'bread')->count());
        $this->assertTrue(Category::query()->where('slug', 'hopia')->exists());
        $this->assertSame('Frozen Goods', Category::query()->where('slug', 'frozen-goods')->value('name'));
    }

    public function test_running_twice_updates_instead_of_duplicating_and_keeps_admin_edits(): void
    {
        $this->artisan('marby:import-legacy')->assertSuccessful();

        // Admin edits after the first import.
        Product::query()->where('legacy_id', 10)->update(['is_active' => false, 'show_price' => true]);

        // Old site changed a price.
        DB::connection('legacy')->table('products')->where('id', 10)->update(['price' => 50]);

        $this->artisan('marby:import-legacy')->assertSuccessful();

        $this->assertSame(4, Product::query()->count());
        $this->assertSame(3, Category::query()->count());

        $pandesal = Product::query()->where('legacy_id', 10)->first();
        $this->assertSame('50.00', $pandesal->price);
        $this->assertFalse($pandesal->is_active, 'admin "hidden" choice is kept');
        $this->assertTrue($pandesal->show_price, 'admin "show price" choice is kept');
    }

    public function test_dry_run_saves_nothing(): void
    {
        $this->artisan('marby:import-legacy', ['--dry-run' => true])->assertSuccessful();

        $this->assertSame(0, Product::query()->count());
        $this->assertSame(0, Category::query()->count());
    }

    public function test_column_names_come_from_config(): void
    {
        Schema::connection('legacy')->create('tbl_items', function (Blueprint $table) {
            $table->integer('item_id');
            $table->string('item_name');
            $table->string('cat');
        });
        DB::connection('legacy')->table('tbl_items')->insert(['item_id' => 7, 'item_name' => 'Otap', 'cat' => 'BISCUITS']);

        config([
            'legacy.table' => 'tbl_items',
            'legacy.columns' => ['id' => 'item_id', 'name' => 'item_name', 'category' => 'cat', 'unit' => null, 'price' => null, 'ingredients' => null, 'description' => null, 'image' => null],
        ]);

        $this->artisan('marby:import-legacy')->assertSuccessful();

        $this->assertSame('Biscuits', Product::query()->where('legacy_id', 7)->first()->category->name);
    }

    public function test_reports_a_clear_error_when_the_table_is_missing(): void
    {
        config(['legacy.table' => 'does_not_exist']);

        $this->artisan('marby:import-legacy')
            ->expectsOutputToContain('Could not read the legacy table')
            ->assertFailed();
    }

    private function makeImage(string $path, int $w, int $h): void
    {
        $im = imagecreatetruecolor($w, $h);
        imagefill($im, 0, 0, imagecolorallocate($im, 220, 180, 120));
        str_ends_with($path, '.png') ? imagepng($im, $path) : imagejpeg($im, $path, 90);
    }
}
