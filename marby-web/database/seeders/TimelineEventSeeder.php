<?php

namespace Database\Seeders;

use App\Models\TimelineEvent;
use Illuminate\Database\Seeder;

/** Sample milestones. Replace with the client's real history. */
class TimelineEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['1976', 'A neighborhood bakery opens', 'Marby starts as a small family bakery serving fresh pan de sal to the community.'],
            ['1985', 'Our first delivery trucks', 'Growing demand brings Marby bread to sari-sari stores in nearby towns.'],
            ['1994', 'A new baking plant', 'A larger plant lets us bake more while keeping our traditional recipes.'],
            ['2003', 'Hopia and biscuits join the family', 'We expand into hopia, biscuits and other Filipino favorites.'],
            ['2015', 'Frozen ready-to-bake line', 'Frozen products bring fresh-from-the-oven taste to homes and businesses.'],
            ['2026', 'Still baking quality', 'Nearly 50 years on, Marby keeps the same commitment to quality baking traditions.'],
        ];

        foreach ($events as $i => [$year, $title, $description]) {
            TimelineEvent::query()->updateOrCreate(
                ['year' => $year, 'title' => $title],
                ['description' => $description, 'sort_order' => $i + 1],
            );
        }
    }
}
