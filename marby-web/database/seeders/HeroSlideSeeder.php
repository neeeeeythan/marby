<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Database\Seeders\Support\SeedImage;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $alts = [
            'Freshly baked Marby bread on a wooden table',
            'Marby pastries ready for merienda',
            'A family sharing Marby bread at breakfast',
            'Marby hopia in assorted flavors',
            'Golden Marby biscuits and cookies',
            'Inside the Marby bakery',
        ];

        foreach ($alts as $i => $alt) {
            $image = SeedImage::store('c'.($i + 1).'.jpg', 'hero');

            HeroSlide::query()->updateOrCreate(
                ['image' => $image],
                ['alt_text' => $alt, 'link_url' => null, 'sort_order' => $i + 1, 'is_active' => true],
            );
        }
    }
}
