<?php

namespace Database\Seeders;

use App\Models\Category;
use Database\Seeders\Support\SeedImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /** name => sample image */
    public const CATEGORIES = [
        'Bread' => 'product-bread.png',
        'Pastries' => 'product-pastry.png',
        'Biscuits' => 'product-biscuits.png',
        'Hopia' => 'product-hopia.png',
        'Frozen' => 'product-frozen.png',
        'Others' => 'product-others.png',
    ];

    public function run(): void
    {
        $order = 1;

        foreach (self::CATEGORIES as $name => $image) {
            Category::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'image' => SeedImage::store($image, 'categories'),
                    'sort_order' => $order++,
                    'is_active' => true,
                ],
            );
        }
    }
}
