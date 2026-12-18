@php
    $nav = [
        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Products', 'url' => route('home').'#products', 'active' => request()->routeIs('category')],
        ['label' => 'About Us', 'url' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Our Story', 'url' => route('timeline'), 'active' => request()->routeIs('timeline')],
        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
    $phone = $siteSettings['contact_phone'] ?? '';
@endphp

{{-- Top bar (desktop only) --}}
<div class="hidden bg-marby-darker text-white/70 lg:block">
    <div class="container-marby flex items-center justify-between gap-4 py-2.5 text-xs">
        <span class="tracking-wide">{{ $siteSettings['site_tagline'] }} &middot; Since 1976</span>
        <div class="flex items-center gap-1">
            <span class="mr-2">Follow us:</span>
            @if ($siteSettings['facebook_url'])
                <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Marby on Facebook" class="inline-flex size-7 items-center justify-center text-marby-red transition hover:text-white">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 9h3l.5-3H14V4.5c0-.9.3-1.5 1.6-1.5H17V.3C16.7.2 15.6 0 14.4 0 11.9 0 10 1.5 10 4.3V6H7v3h3v9h4z"/></svg>
                </a>
            @endif
            @if ($siteSettings['instagram_url'])
                <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Marby on Instagram" class="inline-flex size-7 items-center justify-center text-marby-red transition hover:text-white">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                </a>
            @endif
        </div>
    </div>
</div>

<header
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 8"
    @scroll.window.passive="scrolled = window.scrollY > 8"
    @keydown.escape.window="open = false"
    :class="scrolled ? 'shadow-xl' : ''"
    class="sticky top-0 z-40 bg-marby-dark transition-shadow [view-transition-name:site-header]"
>
    <div class="container-marby flex h-18 items-center justify-between gap-6 transition-[height] duration-300 lg:h-22" :class="scrolled ? 'lg:!h-16' : ''">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="{{ config('app.name') }} home">
            <img src="{{ asset('images/logo.png') }}" alt="Marby" class="h-12 w-auto transition-[height] duration-300 lg:h-14" :class="scrolled ? 'lg:!h-11' : ''" width="206" height="139">
        </a>

        {{-- Desktop nav --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            @foreach ($nav as $item)
                <a href="{{ $item['url'] }}"
                   @class([
                       'px-4 py-2 text-sm font-semibold tracking-wide transition hover:text-marby-red',
                       'text-marby-red' => $item['active'],
                       'text-white' => ! $item['active'],
                   ])
                   @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        {{-- Call us / contact (desktop) --}}
        <div class="hidden items-center gap-3 lg:flex">
            @if ($phone)
                <span class="btn-square border border-white/30 text-marby-red">
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>
                </span>
                <div class="leading-tight">
                    <span class="block text-xs font-semibold text-marby-red">Call Us</span>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="font-semibold text-white hover:text-marby-red">{{ $phone }}</a>
                </div>
            @else
                <a href="{{ route('contact') }}" class="btn-marby">Get in Touch</a>
            @endif
        </div>

        {{-- Mobile toggle --}}
        <button type="button"
                class="-mr-2 inline-flex size-11 items-center justify-center rounded-full text-white hover:bg-white/10 lg:hidden"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-menu"
                aria-label="Toggle menu">
            <svg x-show="! open" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-show="open" x-cloak class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <nav id="mobile-menu" x-show="open" x-collapse x-cloak class="border-t border-white/10 bg-marby-dark lg:hidden" aria-label="Mobile">
        <div class="container-marby flex flex-col gap-1 py-4">
            @foreach ($nav as $item)
                <a href="{{ $item['url'] }}" @click="open = false"
                   @class([
                       'rounded-xl px-4 py-3 font-semibold hover:bg-white/5',
                       'text-marby-red' => $item['active'],
                       'text-white' => ! $item['active'],
                   ])
                   @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
            @if ($phone)
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="btn-marby mt-2">Call {{ $phone }}</a>
            @endif
        </div>
    </nav>
</header>
