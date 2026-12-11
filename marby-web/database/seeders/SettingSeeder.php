<?php

namespace Database\Seeders;

use App\Support\Settings;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Settings::put([
            'site_tagline' => 'Quality Baking Traditions',
            'about_content' => '<p>Marby Food Ventures began in 1976 as a small neighborhood bakery with one goal: to bake bread that Filipino families could enjoy every day. Nearly five decades later, we still follow the same traditions of quality ingredients, careful baking and honest value.</p>'
                .'<h2>What we bake</h2><p>From soft loaves and pan de sal to flaky hopia, biscuits and ready-to-bake frozen goods, our products are made to be shared at breakfast tables, merienda breaks and celebrations across the country.</p>'
                .'<h2>Awards and recognition</h2><ul><li>Sample award: Outstanding Filipino Bakery Brand</li><li>Sample award: Food Safety Excellence Certification</li></ul><p><em>Sample content. Replace with the client\'s real history and awards.</em></p>',
            'contact_email' => 'hello@marby.test',
            'contact_phone' => '+63 2 8000 0000',
            'contact_address' => 'Sample address, Metro Manila, Philippines',
            'map_embed' => 'https://www.google.com/maps?q=Metro+Manila,+Philippines&output=embed',
            'facebook_url' => 'https://www.facebook.com/MarbyPhilippines',
            'instagram_url' => 'https://www.instagram.com/marbyofficialpage/',
            'chat_greeting' => 'Hi! Welcome to Marby. How can we help you today?',
            'notification_email' => 'inquiries@marby.test',
            'seo' => [
                'home' => [
                    'title' => 'Marby Food Ventures | Quality Baking Traditions',
                    'description' => 'Freshly baked Filipino bread, pastries, hopia and biscuits from Marby, baking quality for Filipino families since 1976.',
                ],
                'about' => [
                    'title' => 'About Us | Marby Food Ventures',
                    'description' => 'Learn about Marby Food Ventures, a Filipino bakery brand with quality baking traditions since 1976.',
                ],
                'timeline' => [
                    'title' => 'Our Story | Marby Food Ventures',
                    'description' => 'The Marby heritage timeline, from a neighborhood bakery in 1976 to a trusted Filipino brand.',
                ],
                'contact' => [
                    'title' => 'Contact Us | Marby Food Ventures',
                    'description' => 'Get in touch with Marby Food Ventures for product, distribution and general inquiries.',
                ],
            ],
        ]);
    }
}
