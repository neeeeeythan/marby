<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\Rules\Password;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_send_security_headers_and_a_nonce_csp(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeaderMissing('X-Powered-By');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-([A-Za-z0-9+\/=_-]+)'/", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringNotContainsString("script-src 'self' 'unsafe-inline'", $csp);

        // Every inline script on the page carries the nonce from the header.
        preg_match("/'nonce-([^']+)'/", $csp, $m);
        $html = $response->getContent();
        preg_match_all('/<script(?![^>]*\bsrc=)(?![^>]*type="application\/json")[^>]*>/', $html, $tags);
        $this->assertNotEmpty($tags[0]);
        foreach ($tags[0] as $tag) {
            $this->assertStringContainsString('nonce="'.$m[1].'"', $tag, "Inline script without nonce: $tag");
        }
    }

    public function test_admin_pages_are_never_indexed(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_admin_login_is_rate_limited(): void
    {
        $user = User::factory()->create(['password' => 'correct-horse-1']);

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(Login::class)
                ->fillForm(['email' => $user->email, 'password' => 'wrong-'.$i])
                ->call('authenticate')
                ->assertHasFormErrors(['email']);
        }

        // Sixth try within the minute is refused even with the right password.
        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'correct-horse-1'])
            ->call('authenticate')
            ->assertNotified();

        $this->assertGuest();
    }

    public function test_admins_have_profile_with_two_factor_setup(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/profile')
            ->assertOk()
            ->assertSee('Authenticator app');

        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $this->assertSame('JBSWY3DPEHPK3PXP', $user->fresh()->getAppAuthenticationSecret());
        $this->assertNotSame('JBSWY3DPEHPK3PXP', $user->fresh()->getRawOriginal('app_authentication_secret'), 'Secret must be encrypted at rest.');
    }

    public function test_weak_admin_passwords_are_rejected(): void
    {
        $validator = validator(['password' => 'aaaaaaaaaa'], ['password' => [Password::default()]]);
        $this->assertTrue($validator->fails());

        $validator = validator(['password' => 'bakery1976rolls'], ['password' => [Password::default()]]);
        $this->assertFalse($validator->fails());
    }
}
