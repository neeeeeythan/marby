@props([
    'page' => null,
    'title' => null,
    'description' => null,
    'image' => null,
    // [['name' => 'Products', 'url' => '...'], ...] for inner pages; Home is added automatically.
    'breadcrumbs' => [],
    'noindex' => false,
])
@php
    use App\Support\Settings;
    use Illuminate\Support\Facades\Vite;

    $seo = $page ? Settings::seo($page) : ['title' => config('app.name'), 'description' => ''];
    $metaTitle = $title ?? $seo['title'];
    $metaDescription = \Illuminate\Support\Str::limit(trim(strip_tags($description ?? $seo['description'])), 160);
    $ogImage = $image ?? asset('images/og-image.jpg');
    $canonical = url()->current();

    // Only the live site should be indexed. Staging and local copies ask search engines to stay away.
    $robots = ($noindex || ! app()->isProduction()) ? 'noindex, nofollow' : 'index, follow, max-image-preview:large';

    $s = Settings::all();
    $graph = [
        array_filter([
            '@type' => 'Bakery',
            '@id' => url('/').'#organization',
            'name' => config('app.name'),
            'slogan' => $s['site_tagline'] ?? null,
            'foundingDate' => '1976',
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'image' => asset('images/og-image.jpg'),
            'telephone' => ($s['contact_phone'] ?? '') ?: null,
            'email' => ($s['contact_email'] ?? '') ?: null,
            'address' => ($s['contact_address'] ?? '') ?: null,
            'areaServed' => 'PH',
            'sameAs' => array_values(array_filter([$s['facebook_url'] ?? null, $s['instagram_url'] ?? null])) ?: null,
        ]),
        [
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'name' => config('app.name'),
            'url' => url('/'),
            'inLanguage' => 'en-PH',
            'publisher' => ['@id' => url('/').'#organization'],
        ],
    ];
    if ($breadcrumbs) {
        $items = array_merge([['name' => 'Home', 'url' => url('/')]], $breadcrumbs);
        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($crumb, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ])->all(),
        ];
    }
    $jsonLd = ['@context' => 'https://schema.org', '@graph' => $graph];
@endphp
<!DOCTYPE html>
<html lang="en-PH">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle }}</title>
    @if ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}">
    @endif
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#e11f26">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_PH">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    @if ($metaDescription)
        <meta property="og:description" content="{{ $metaDescription }}">
    @endif
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    @unless ($image)
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endunless
    <meta property="og:image:alt" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    @if ($metaDescription)
        <meta name="twitter:description" content="{{ $metaDescription }}">
    @endif
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    {{-- Start downloading the two main fonts right away instead of after the CSS is parsed. --}}
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/karla/files/karla-latin-wght-normal.woff2') }}">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/fraunces/files/fraunces-latin-wght-normal.woff2') }}">

    {{-- Animations: hide reveal items only when JS runs; show everything if the script fails to load. --}}
    <script nonce="{{ Vite::cspNonce() }}">
        document.documentElement.classList.add('js');
        setTimeout(function () {
            if (! window.__revealReady) document.documentElement.classList.add('reveal-fallback');
        }, 2500);
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json" nonce="{{ Vite::cspNonce() }}">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    {{ $head ?? '' }}
</head>
<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:font-bold focus:text-marby-red focus:shadow-marby">
        Skip to content
    </a>

    <div class="scroll-progress" aria-hidden="true"></div>

    @include('partials.header')

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    @include('partials.footer')

    @include('partials.chat')
</body>
</html>
