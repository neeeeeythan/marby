<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\Support\SeedImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample products for testing. Names and prices are placeholders, not the client's real catalog.
 */
class ProductSeeder extends Seeder
{
    private const COMMON_BREAD = 'Wheat flour, water, sugar, yeast, vegetable shortening, iodized salt, milk powder.';

    public function run(): void
    {
        $catalog = [
            'bread' => [
                ['Classic White Loaf', '600 grams', 'Soft, fluffy sliced white bread for everyday sandwiches and toast.', 72.00, self::COMMON_BREAD],
                ['Whole Wheat Loaf', '600 grams', 'Hearty sliced bread made with whole wheat flour.', 85.00, 'Whole wheat flour, wheat flour, water, brown sugar, yeast, shortening, salt.'],
                ['Pan de Sal', '10 pieces', 'The Filipino breakfast favorite, lightly crusted and soft inside.', 45.00, self::COMMON_BREAD.' Bread crumbs.'],
                ['Milky Loaf', '450 grams', 'Extra soft loaf with a gentle milky sweetness.', 68.00, self::COMMON_BREAD.' Evaporated milk.'],
                ['Raisin Loaf', '500 grams', 'Sweet loaf studded with plump raisins.', 78.00, self::COMMON_BREAD.' Raisins.'],
                ['Spanish Bread', '6 pieces', 'Rolled buns with a buttery, sugary filling.', 55.00, ''],
                ['Ube Cheese Pandesal', '6 pieces', 'Purple yam pandesal with a cheesy center.', 75.00, ''],
                ['Monay', '4 pieces', 'Dense, slightly sweet classic bread roll.', 40.00, ''],
            ],
            'pastries' => [
                ['Ensaymada', '4 pieces', 'Buttery brioche coil topped with sugar and grated cheese.', 120.00, 'Wheat flour, butter, eggs, sugar, cheese, yeast, salt.'],
                ['Cheese Roll', '6 pieces', 'Flaky roll with a creamy cheese filling.', 95.00, ''],
                ['Mango Turnover', '4 pieces', 'Golden pastry filled with sweet mango jam.', 110.00, ''],
                ['Egg Pie Slice', '1 slice', 'Silky egg custard baked in a crumbly crust.', 45.00, 'Eggs, milk, sugar, wheat flour, butter.'],
                ['Pianono', '1 roll', 'Light chiffon roll with a buttery sugar filling.', 85.00, ''],
                ['Mamon', '6 pieces', 'Soft, airy butter sponge cakes.', 90.00, ''],
                ['Cinnamon Roll', '4 pieces', 'Swirled roll with cinnamon sugar and icing.', 125.00, ''],
            ],
            'biscuits' => [
                ['Butter Cookies', '200 grams', 'Crisp golden cookies with rich butter flavor.', 65.00, 'Wheat flour, butter, sugar, eggs, vanilla.'],
                ['Otap', '150 grams', 'Flaky, sugar-glazed puff biscuits.', 55.00, ''],
                ['Broas', '150 grams', 'Light ladyfinger biscuits, great with coffee.', 50.00, ''],
                ['Galletas', '200 grams', 'Classic crunchy biscuits for merienda.', 48.00, ''],
                ['Uraro', '120 grams', 'Melt-in-your-mouth arrowroot cookies.', 60.00, 'Arrowroot flour, butter, sugar, eggs.'],
                ['Chocolate Crinkles', '8 pieces', 'Fudgy chocolate cookies rolled in powdered sugar.', 70.00, ''],
                ['Cheese Sticks', '150 grams', 'Crunchy baked sticks with real cheese.', 58.00, ''],
            ],
            'hopia' => [
                ['Hopia Mongo', '6 pieces', 'Flaky pastry filled with sweet mung bean paste.', 60.00, 'Wheat flour, mung beans, sugar, vegetable oil, shortening.'],
                ['Hopia Ube', '6 pieces', 'Classic hopia with purple yam filling.', 65.00, 'Wheat flour, purple yam, sugar, vegetable oil, shortening.'],
                ['Hopia Baboy', '6 pieces', 'Savory-sweet winter melon filling with a hint of pork fat.', 65.00, ''],
                ['Hopia Pandan', '6 pieces', 'Fragrant pandan-flavored mung bean filling.', 65.00, ''],
                ['Hopia Pineapple', '6 pieces', 'Tangy pineapple jam in a flaky crust.', 68.00, ''],
                ['Hopia Assorted Box', '12 pieces', 'A mix of our best-loved hopia flavors, great for pasalubong.', 130.00, ''],
            ],
            'frozen' => [
                ['Frozen Pan de Sal Dough', '20 pieces', 'Ready-to-bake pan de sal for fresh bread at home.', 95.00, self::COMMON_BREAD],
                ['Frozen Ensaymada', '6 pieces', 'Thaw, warm and serve.', 180.00, ''],
                ['Frozen Pizza Dough', '2 bases', 'Hand-stretched pizza bases, ready for your toppings.', 120.00, ''],
                ['Frozen Spanish Bread', '12 pieces', 'Bake-from-frozen Spanish bread.', 110.00, ''],
                ['Frozen Cheese Roll', '12 pieces', 'Ready-to-bake cheese rolls for parties.', 150.00, ''],
                ['Frozen Puff Pastry Sheets', '500 grams', 'Buttery pastry sheets for home baking.', 165.00, ''],
            ],
            'others' => [
                ['Peanut Butter Spread', '220 grams', 'Smooth, creamy peanut spread.', 85.00, 'Roasted peanuts, sugar, salt, vegetable oil.'],
                ['Coco Jam', '250 grams', 'Sweet coconut caramel spread (matamis na bao).', 90.00, ''],
                ['Ube Halaya', '250 grams', 'Rich purple yam jam.', 120.00, ''],
                ['Garlic Toast', '150 grams', 'Crunchy twice-baked garlic bread slices.', 55.00, ''],
                ['Bread Crumbs', '250 grams', 'Fine crumbs for breading and baking.', 40.00, ''],
                ['Brownies', '6 pieces', 'Chewy chocolate brownies.', 115.00, ''],
            ],
        ];

        $images = CategorySeeder::CATEGORIES;

        foreach ($catalog as $categorySlug => $products) {
            $category = Category::query()->where('slug', $categorySlug)->firstOrFail();
            $image = SeedImage::store($images[$category->name], 'products');

            foreach ($products as $i => [$name, $unit, $description, $price, $ingredients]) {
                Product::query()->updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'unit' => $unit,
                        'description' => $description,
                        'ingredients' => $ingredients ?: null,
                        'price' => $price,
                        // Mix of shown and hidden prices so both states can be tested.
                        'show_price' => $i % 3 !== 2,
                        'image' => $image,
                        'sort_order' => $i + 1,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
