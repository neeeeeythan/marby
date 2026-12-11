<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['Where can I buy Marby products?', 'Marby products are available in supermarkets, groceries and partner stores nationwide. Message us for the store nearest you.', 'Message us on Facebook', 'https://www.facebook.com/MarbyPhilippines'],
            ['Do you accept online orders?', 'We do not take orders on this website. Please contact us and our team will help you find a store or distributor.', 'Go to Contact Form', '/contact'],
            ['Can I become a distributor or reseller?', 'Yes! Send us your details through the contact form and our sales team will get in touch.', 'Go to Contact Form', '/contact'],
            ['Are your products halal or allergen-free?', 'Ingredients are listed on each product page. For specific allergen or certification questions, please contact us.', null, null],
            ['Do you accept bulk or event orders?', 'We accept bulk orders for events and businesses. Contact us with the products and quantities you need.', 'Call us', 'tel:+63280000000'],
            ['What are your office hours?', 'Our office is open Monday to Saturday, 8:00 AM to 5:00 PM.', null, null],
        ];

        foreach ($faqs as $i => [$question, $answer, $label, $url]) {
            Faq::query()->updateOrCreate(
                ['question' => $question],
                ['answer' => $answer, 'link_label' => $label, 'link_url' => $url, 'sort_order' => $i + 1, 'is_active' => true],
            );
        }
    }
}
