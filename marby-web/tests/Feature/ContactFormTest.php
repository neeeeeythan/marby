<?php

namespace Tests\Feature;

use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private array $valid = [
        'name' => 'Juan Dela Cruz',
        'email' => 'juan@example.com',
        'phone' => '+63 917 123 4567',
        'subject' => 'Bulk order',
        'message' => 'Hi, I would like to ask about bulk hopia orders.',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        RateLimiter::clear('contact');
        Settings::put(['notification_email' => 'inquiries@marby.test']);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->post('/contact', [])
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_invalid_email_and_phone_are_rejected(): void
    {
        $this->post('/contact', [...$this->valid, 'email' => 'not-an-email', 'phone' => 'call me maybe'])
            ->assertSessionHasErrors(['email', 'phone']);
    }

    public function test_valid_inquiry_is_saved_and_emailed(): void
    {
        $this->post('/contact', $this->valid)
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('inquiries', [
            'email' => 'juan@example.com',
            'subject' => 'Bulk order',
            'is_read' => false,
        ]);

        Mail::assertSent(InquiryReceived::class, fn (InquiryReceived $mail) => $mail->hasTo('inquiries@marby.test')
            && $mail->hasReplyTo('juan@example.com'));
    }

    public function test_inquiry_is_saved_even_without_a_notification_email(): void
    {
        Settings::put(['notification_email' => '']);

        $this->post('/contact', $this->valid)->assertSessionHas('status');

        $this->assertDatabaseCount('inquiries', 1);
        Mail::assertNothingSent();
    }

    public function test_honeypot_submissions_are_silently_dropped(): void
    {
        $this->post('/contact', [...$this->valid, 'website' => 'http://spam.example'])
            ->assertSessionHas('status');

        $this->assertDatabaseCount('inquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_submissions_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $this->valid)->assertSessionHas('status');
        }

        $this->post('/contact', $this->valid)
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHasErrors('form');

        $this->assertSame(5, Inquiry::query()->count());
    }
}
