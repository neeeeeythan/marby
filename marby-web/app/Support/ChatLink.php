<?php

namespace App\Support;

/**
 * Link button under a chat answer. Only safe link types are passed to the page:
 * site pages (/...), http(s), tel: and mailto:.
 */
class ChatLink
{
    /** @return array{label: string, url: string, external: bool}|null */
    public static function make(?string $label, ?string $url): ?array
    {
        $label = trim((string) $label);
        $url = trim((string) $url);

        if ($label === '' || $url === '') {
            return null;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return ['label' => $label, 'url' => url($url), 'external' => false];
        }

        if (preg_match('/^(tel|mailto):/i', $url)) {
            return ['label' => $label, 'url' => $url, 'external' => false];
        }

        if (preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
            $host = parse_url($url, PHP_URL_HOST);
            $external = $host !== parse_url(config('app.url'), PHP_URL_HOST);

            return ['label' => $label, 'url' => $url, 'external' => $external];
        }

        return null;
    }
}
