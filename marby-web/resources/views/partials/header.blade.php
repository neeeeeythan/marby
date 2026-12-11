@php
    $nav = [
        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Our Products', 'url' => route('home').'#products', 'active' => false],
        ['label' => 'About Us', 'url' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Our Story', 'url' => route('timeline'), 'active' => request()->routeIs('timeline')],
    ];
@endphp

{{-- Announcement bar --}}
<div class="bg-marby-maroon text-marby-cream">
    <div class="container-marby flex items-center justify-between gap-4 py-2 text-xs">
        <span class="tracking-wide">{{ $siteSettings['site_tagline'] }} &middot; Since 1976</span>
        <div class="hidden items-center gap-4 sm:flex">
            @if ($siteSettings['facebook_url'])
                <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" class="hover:text-marby-gold-soft">Facebook</a>
            @endif
            @if ($siteSettings['instagram_url'])
                <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener" class="hover:text-marby-gold-soft">Instagram</a>
            @endif
        </div>
    </div>
</div>

<header
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 8"
    @scroll.window.passive="scrolled = window.scrollY > 8"
    @keydown.escape.window="open = false"
    :class="scrolled ? 'shadow-marby bg-marby-paper/95 backdrop-blur' : 'bg-marby-paper'"
    class="sticky top-0 z-40 border-b border-marby-gold-soft/40 transition-shadow"
>
    <div class="container-marby flex h-18 items-center justify-between gap-6 lg:h-20">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="{{ config('app.name') }} home">
            <img src="{{ asset('images/logo.png') }}" alt="Marby" class="h-11 w-auto lg:h-13" width="206" height="139">
            <span class="hidden font-serif text-sm text-marby-muted italic md:inline">{{ $siteSettings['site_tagline'] }}</span>
        </a>

        {{-- Desktop nav --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            @foreach ($nav as $item)
                <a href="{{ $item['url'] }}"
                   @class([
                       'rounded-full px-4 py-2 text-sm font-semibold transition hover:text-marby-red',
                       'text-marby-red' => $item['active'],
                       'text-marby-cocoa' => ! $item['active'],
                   ])
                   @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn-marby ml-3" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a>
        </nav>

        {{-- Mobile toggle --}}
        <button type="button"
                class="-mr-2 inline-flex size-11 items-center justify-center rounded-full text-marby-cocoa hover:bg-marby-cream lg:hidden"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-menu"
                aria-label="Toggle menu">
            <svg x-show="! open" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-show="open" x-cloak class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <nav id="mobile-menu" x-show="open" x-collapse x-cloak class="border-t border-marby-gold-soft/40 bg-marby-paper lg:hidden" aria-label="Mobile">
        <div class="container-marby flex flex-col gap-1 py-4">
            @foreach ($nav as $item)
                <a href="{{ $item['url'] }}" @click="open = false"
                   @class([
                       'rounded-xl px-4 py-3 font-semibold hover:bg-marby-cream',
                       'bg-marby-cream text-marby-red' => $item['active'],
                       'text-marby-cocoa' => ! $item['active'],
                   ])
                   @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn-marby mt-2">Contact Us</a>
        </div>
    </nav>
</header>
