<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Support\ChatLink;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_data_is_embedded_on_public_pages(): void
    {
        Settings::put(['chat_greeting' => 'Kumusta! How can we help?']);
        Faq::query()->create(['question' => 'Where can I buy?', 'answer' => 'In stores.', 'is_active' => true]);
        Faq::query()->create(['question' => 'Hidden question', 'answer' => 'Nope.', 'is_active' => false]);

        foreach (['/', '/contact'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('id="faq-chat-data"', false)
                ->assertSee('Kumusta! How can we help?')
                ->assertSee('Where can I buy?')
                ->assertDontSee('Hidden question');
        }
    }

    public function test_chat_links_only_allow_safe_urls(): void
    {
        $this->assertSame(url('/contact'), ChatLink::make('Contact', '/contact')['url']);
        $this->assertTrue(ChatLink::make('FB', 'https://www.facebook.com/MarbyPhilippines')['external']);
        $this->assertSame('tel:+63280000000', ChatLink::make('Call', 'tel:+63280000000')['url']);
        $this->assertNull(ChatLink::make('Bad', 'javascript:alert(1)'));
        $this->assertNull(ChatLink::make('Bad', '//evil.example'));
        $this->assertNull(ChatLink::make('', '/contact'));
    }
}
