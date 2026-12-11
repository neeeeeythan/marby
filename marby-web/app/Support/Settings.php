<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Cached access to the key-value site settings.
 *
 * Usage: Settings::get('contact_email'), Settings::seo('home').
 */
class Settings
{
    private const CACHE_KEY = 'site_settings';

    /** Defaults used when a key has not been saved in the admin yet. */
    public const DEFAULTS = [
        'site_tagline' => 'Quality Baking Traditions',
        'about_content' => '',
        'about_image' => null,
        'contact_email' => '',
        'contact_phone' => '',
        'contact_address' => '',
        'map_embed' => '',
        'facebook_url' => 'https://www.facebook.com/MarbyPhilippines',
        'instagram_url' => 'https://www.instagram.com/marbyofficialpage/',
        'chat_greeting' => 'Hi! Welcome to Marby. How can we help you today?',
        'notification_email' => '',
        'seo' => [
            'home' => ['title' => 'Marby Food Ventures | Quality Baking Traditions', 'description' => ''],
            'about' => ['title' => 'About Us | Marby Food Ventures', 'description' => ''],
            'timeline' => ['title' => 'Our Story | Marby Food Ventures', 'description' => ''],
            'contact' => ['title' => 'Contact Us | Marby Food Ventures', 'description' => ''],
        ],
    ];

    /** @var array<string, mixed>|null */
    private static ?array $loaded = null;

    public static function all(): array
    {
        if (self::$loaded !== null) {
            return self::$loaded;
        }

        try {
            $stored = Cache::rememberForever(self::CACHE_KEY, fn () => Schema::hasTable('settings')
                ? Setting::query()->pluck('value', 'key')->all()
                : []);
        } catch (Throwable) {
            $stored = [];
        }

        return self::$loaded = array_replace_recursive(self::DEFAULTS, $stored);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = Arr::get(self::all(), $key);

        return blank($value) ? $default ?? $value : $value;
    }

    /** @return array{title: string, description: string} */
    public static function seo(string $page): array
    {
        return [
            'title' => (string) (self::get("seo.$page.title") ?: config('app.name')),
            'description' => (string) self::get("seo.$page.description", ''),
        ];
    }

    /** Public URL for an image setting stored on the public disk, or null. */
    public static function imageUrl(string $key): ?string
    {
        $path = self::get($key);

        return is_string($path) && $path !== '' ? Storage::disk('public')->url($path) : null;
    }

    /**
     * Safe Google Maps embed URL from the map_embed setting.
     *
     * Admins may paste either the full <iframe> code from Google Maps or just its URL.
     * Anything that is not a Google Maps embed is ignored, so no arbitrary HTML is output.
     */
    public static function mapEmbedSrc(): ?string
    {
        $raw = trim((string) self::get('map_embed', ''));

        if ($raw === '') {
            return null;
        }

        if (preg_match('/src\s*=\s*["\']([^"\']+)["\']/i', $raw, $m)) {
            $raw = html_entity_decode($m[1]);
        }

        $parts = parse_url($raw);
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        parse_str($parts['query'] ?? '', $query);

        $isGoogle = in_array($host, ['www.google.com', 'google.com', 'maps.google.com'], true);
        $isEmbed = str_starts_with($path, '/maps/embed') || (str_starts_with($path, '/maps') && ($query['output'] ?? '') === 'embed');

        return ($parts['scheme'] ?? '') === 'https' && $isGoogle && $isEmbed ? $raw : null;
    }

    /** Save several top-level keys at once and clear the cache. */
    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        self::flush();
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        self::$loaded = null;
    }
}
