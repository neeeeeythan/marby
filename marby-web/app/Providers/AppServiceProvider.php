<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Faq;
use App\Support\ChatLink;
use App\Support\Settings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Every link and asset uses https when the site address is https (some cPanel proxies report http).
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceHttps();
        }

        // Production safety: no "migrate:fresh" or "db:wipe" by accident. Locally, catch slow N+1 queries early.
        DB::prohibitDestructiveCommands(app()->isProduction());
        Model::preventLazyLoading(! app()->isProduction());

        // Admin passwords (user form, profile page, password reset). On the live site, also reject
        // passwords that appear in known data breaches.
        Password::defaults(function () {
            $rule = Password::min(10)->letters()->numbers()->max(255);

            return app()->isProduction() ? $rule->uncompromised() : $rule;
        });

        // Contact form: 5 messages per 10 minutes per IP. Over the limit, show a form error instead of a 429 page.
        RateLimiter::for('contact', fn (Request $request) => Limit::perMinutes(10, 5)
            ->by($request->ip())
            ->response(fn () => redirect()
                ->to(route('contact').'#contact-form')
                ->withInput()
                ->withErrors(['form' => 'You have sent several messages in a short time. Please wait a few minutes and try again.'])));

        // Site settings for the header and footer on every public page.
        View::composer(['partials.header', 'partials.footer'], function ($view) {
            $view->with('siteSettings', Settings::all());
        });

        // FAQ chat box data, embedded in every public page (no API call).
        View::composer('partials.chat', function ($view) {
            $view->with('chatData', [
                'greeting' => (string) Settings::get('chat_greeting', ''),
                'faqs' => Faq::query()->active()->ordered()->get()->map(fn (Faq $faq) => [
                    'id' => $faq->id,
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                    'link' => ChatLink::make($faq->link_label, $faq->link_url),
                ])->values(),
            ]);
        });

        View::composer('partials.footer', function ($view) {
            $view->with('footerCategories', Category::query()->active()->ordered()->get(['id', 'name', 'slug', 'image']));
        });
    }
}
