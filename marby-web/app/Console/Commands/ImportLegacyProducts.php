<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Support\ImageOptimizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Imports products from the old site's database. Safe to run more than once:
 * products are matched by legacy_id and updated in place.
 */
class ImportLegacyProducts extends Command
{
    protected $signature = 'marby:import-legacy
        {--images= : Folder with the old site\'s image files (overrides LEGACY_IMAGES_PATH)}
        {--dry-run : Show what would happen without saving anything}
        {--refresh-images : Re-copy images even for products that already have their imported image}';

    protected $description = 'Import products from the old Marby website database (configure in config/legacy.php)';

    private array $stats = ['created' => 0, 'updated' => 0, 'unchanged' => 0, 'skipped' => 0, 'images' => 0, 'missing_images' => 0, 'categories' => 0];

    /** @var array<string, Category> */
    private array $categoryCache = [];

    public function handle(): int
    {
        $config = config('legacy');
        $columns = $config['columns'];
        $dryRun = (bool) $this->option('dry-run');
        $imagesPath = $this->option('images') ?: $config['images_path'];

        if (blank($columns['id'] ?? null) || blank($columns['name'] ?? null)) {
            $this->error('config/legacy.php must map at least "id" and "name".');

            return self::FAILURE;
        }

        try {
            $rows = DB::connection($config['connection'])->table($config['table'])->orderBy($columns['id'])->get();
        } catch (Throwable $e) {
            $this->error('Could not read the legacy table "'.$config['table'].'": '.$e->getMessage());
            $this->line('Check the LEGACY_DB_* values in .env and the table/column names in config/legacy.php.');

            return self::FAILURE;
        }

        if ($imagesPath && ! is_dir($imagesPath)) {
            $this->warn("Image folder not found: {$imagesPath}. Products will be imported without images.");
            $imagesPath = null;
        } elseif (! $imagesPath) {
            $this->warn('No image folder given (--images or LEGACY_IMAGES_PATH). Products will be imported without images.');
        }

        $this->info(($dryRun ? '[DRY RUN] ' : '')."Found {$rows->count()} legacy products.");

        $bar = $this->output->createProgressBar($rows->count());

        foreach ($rows as $row) {
            $this->importRow((array) $row, $columns, $config, $imagesPath, $dryRun);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(['Result', 'Count'], collect($this->stats)->map(fn ($n, $k) => [str_replace('_', ' ', ucfirst($k)), $n])->values());

        if ($dryRun) {
            $this->comment('Dry run: nothing was saved.');
        }

        return self::SUCCESS;
    }

    private function importRow(array $row, array $columns, array $config, ?string $imagesPath, bool $dryRun): void
    {
        $value = fn (string $field) => filled($columns[$field] ?? null) ? ($row[$columns[$field]] ?? null) : null;

        $legacyId = (int) $value('id');
        $name = trim(html_entity_decode(strip_tags((string) $value('name')), ENT_QUOTES | ENT_HTML5));

        if ($legacyId <= 0 || $name === '') {
            $this->stats['skipped']++;

            return;
        }

        $category = $this->category((string) $value('category'), $config['categories'], $dryRun);

        $attributes = [
            'category_id' => $category?->id,
            'name' => $name,
            'unit' => $this->clean($value('unit')),
            'price' => is_numeric($value('price')) ? round((float) $value('price'), 2) : null,
            'ingredients' => $this->clean($value('ingredients')),
        ];

        if (filled($columns['description'] ?? null)) {
            $attributes['description'] = $this->clean($value('description'));
        }

        $product = Product::query()->where('legacy_id', $legacyId)->first();

        if ($dryRun) {
            $this->stats[$product ? 'updated' : 'created']++;

            return;
        }

        if (! $product) {
            $product = new Product([
                'legacy_id' => $legacyId,
                'slug' => $this->uniqueSlug($name, $legacyId),
                ...$config['defaults'],
            ]);
        }

        $product->fill($attributes);

        // Image: stored under a fixed name per legacy id, so re-runs do not create duplicates.
        $imageFile = $this->clean($value('image'));
        $targetPath = 'products/legacy-'.$legacyId.'.webp';

        if ($imageFile && $imagesPath && ($this->option('refresh-images') || $product->image !== $targetPath || ! Storage::disk('public')->exists($targetPath))) {
            $source = $this->findImage($imagesPath, $imageFile);

            if ($source) {
                try {
                    ImageOptimizer::storeFromPath($source, $targetPath, 1200);
                    $product->image = $targetPath;
                    $this->stats['images']++;
                } catch (Throwable $e) {
                    $this->stats['missing_images']++;
                    $this->newLine();
                    $this->warn("  Could not read image for #{$legacyId} ({$imageFile}): {$e->getMessage()}");
                }
            } else {
                $this->stats['missing_images']++;
            }
        }

        if (! $product->exists) {
            $product->save();
            $this->stats['created']++;
        } elseif ($product->isDirty()) {
            $product->save();
            $this->stats['updated']++;
        } else {
            $this->stats['unchanged']++;
        }
    }

    private function category(string $legacyName, array $map, bool $dryRun): ?Category
    {
        $key = Str::upper(trim($legacyName));
        $name = $map[$key] ?? ($key === '' ? 'Others' : Str::title(Str::lower($key)));
        $slug = Str::slug($name);

        if (isset($this->categoryCache[$slug])) {
            return $this->categoryCache[$slug];
        }

        $category = Category::query()->where('slug', $slug)->first();

        if (! $category && ! $dryRun) {
            $category = Category::query()->create(['name' => $name, 'slug' => $slug, 'is_active' => true]);
            $this->stats['categories']++;
        }

        return $this->categoryCache[$slug] = $category ?? new Category(['name' => $name, 'slug' => $slug]);
    }

    private function uniqueSlug(string $name, int $legacyId): string
    {
        $slug = Str::slug($name) ?: 'product';

        return Product::query()->where('slug', $slug)->exists() ? $slug.'-'.$legacyId : $slug;
    }

    /** Finds the image by its stored path, its file name, or a case-insensitive match. */
    private function findImage(string $folder, string $file): ?string
    {
        $folder = rtrim($folder, '/\\');
        $file = ltrim(str_replace('\\', '/', $file), '/');

        foreach ([$folder.'/'.$file, $folder.'/'.basename($file), $folder.'/'.preg_replace('#^img/#i', '', $file)] as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        $wanted = Str::lower(basename($file));
        foreach (glob($folder.'/*') ?: [] as $candidate) {
            if (Str::lower(basename($candidate)) === $wanted) {
                return $candidate;
            }
        }

        return null;
    }

    private function clean(mixed $value): ?string
    {
        $value = trim(html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5));

        return $value === '' ? null : $value;
    }
}
