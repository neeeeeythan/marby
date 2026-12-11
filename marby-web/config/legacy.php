<?php

/*
|--------------------------------------------------------------------------
| Legacy product import (php artisan marby:import-legacy)
|--------------------------------------------------------------------------
|
| Everything about the OLD site's database lives here. When the real table
| and column names are confirmed, change them in this file only.
|
*/

return [

    // Database connection defined in config/database.php ("legacy", LEGACY_DB_* in .env).
    'connection' => env('LEGACY_DB_CONNECTION', 'legacy'),

    // Table that holds the old products.
    'table' => env('LEGACY_PRODUCTS_TABLE', 'products'),

    // New field => old column. Set a value to null if the old table does not have it.
    'columns' => [
        'id' => 'id',
        'name' => 'name',
        'category' => 'category',   // text such as BREAD, PASTRIES, HOPIA
        'unit' => 'unit',
        'price' => 'price',
        'ingredients' => 'ingredients',
        'description' => null,
        'image' => 'image',         // file name, e.g. "pandesal.jpg" or "img/pandesal.jpg"
    ],

    // Old category text => new category name. Anything not listed is title-cased ("FROZEN GOODS" => "Frozen Goods").
    'categories' => [
        'BREAD' => 'Bread',
        'PASTRIES' => 'Pastries',
        'PASTRY' => 'Pastries',
        'BISCUITS' => 'Biscuits',
        'BISCUIT' => 'Biscuits',
        'HOPIA' => 'Hopia',
        'FROZEN' => 'Frozen',
        'OTHERS' => 'Others',
        'OTHER' => 'Others',
    ],

    // Local folder with the old site's /img/ files. Can also be passed with --images=...
    'images_path' => env('LEGACY_IMAGES_PATH'),

    // Defaults for NEW products only. Re-running the import never changes these on existing products,
    // so edits made in the admin (hidden products, shown prices, order) are kept.
    'defaults' => [
        'is_active' => true,
        'show_price' => false,
    ],
];
