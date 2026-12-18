@php
    $chevron = '<svg class="size-3 text-marby-red" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>';
    $link = 'inline-flex items-center gap-2 transition hover:translate-x-1 hover:text-white';
@endphp
<footer class="mt-auto bg-marby-dark text-white/65">
    <div data-reveal-stagger="70" class="container-marby grid gap-12 py-16 sm:grid-cols-2 lg:grid-cols-4 lg:py-20">
        <div>
            <h2 class="font-serif text-xl font-bold !text-white">Get in Touch</h2>
            <ul class="mt-6 space-y-3 text-sm">
                @if ($siteSettings['contact_address'])
                    <li class="flex gap-3"><svg class="mt-0.5 size-4 shrink-0 text-marby-red" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.3 7 13 7 13s7-7.7 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>{{ $siteSettings['contact_address'] }}</li>
                @endif
                @if ($siteSettings['contact_phone'])
                    <li class="flex gap-3"><svg class="mt-0.5 size-4 shrink-0 text-marby-red" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg><a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone']) }}" class="hover:text-white">{{ $siteSettings['contact_phone'] }}</a></li>
                @endif
                @if ($siteSettings['contact_email'])
                    <li class="flex gap-3"><svg class="mt-0.5 size-4 shrink-0 text-marby-red" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2 5h20v14H2zm2 2v.5l8 5 8-5V7z"/></svg><a href="mailto:{{ $siteSettings['contact_email'] }}" class="break-all hover:text-white">{{ $siteSettings['contact_email'] }}</a></li>
                @endif
                @unless ($siteSettings['contact_address'] || $siteSettings['contact_phone'] || $siteSettings['contact_email'])
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Send us a message</a></li>
                @endunless
            </ul>
            <div class="mt-6 flex gap-2">
                @if ($siteSettings['facebook_url'])
                    <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Marby on Facebook" class="btn-square border border-white/30 transition hover:border-marby-red hover:bg-marby-red hover:text-white">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 9h3l.5-3H14V4.5c0-.9.3-1.5 1.6-1.5H17V.3C16.7.2 15.6 0 14.4 0 11.9 0 10 1.5 10 4.3V6H7v3h3v9h4z"/></svg>
                    </a>
                @endif
                @if ($siteSettings['instagram_url'])
                    <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Marby on Instagram" class="btn-square border border-white/30 transition hover:border-marby-red hover:bg-marby-red hover:text-white">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                @endif
            </div>
        </div>

        <div>
            <h2 class="font-serif text-xl font-bold !text-white">Quick Links</h2>
            <ul class="mt-6 space-y-3 text-sm">
                <li><a href="{{ route('home') }}#products" class="{{ $link }}">{!! $chevron !!}Our Products</a></li>
                <li><a href="{{ route('about') }}" class="{{ $link }}">{!! $chevron !!}About Us</a></li>
                <li><a href="{{ route('timeline') }}" class="{{ $link }}">{!! $chevron !!}Our Story</a></li>
                <li><a href="{{ route('contact') }}" class="{{ $link }}">{!! $chevron !!}Contact Us</a></li>
            </ul>
        </div>

        <div>
            <h2 class="font-serif text-xl font-bold !text-white">Products</h2>
            <ul class="mt-6 space-y-3 text-sm">
                @foreach ($footerCategories as $category)
                    <li><a href="{{ route('category', $category->slug) }}" class="{{ $link }}">{!! $chevron !!}{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="font-serif text-xl font-bold !text-white">Product Gallery</h2>
            <ul class="mt-6 grid grid-cols-3 gap-2" role="list">
                @foreach ($footerCategories->take(6) as $category)
                    @if ($category->imageUrl())
                        <li>
                            <a href="{{ route('category', $category->slug) }}" class="flex aspect-square items-center justify-center rounded-lg bg-white p-1.5 transition hover:ring-2 hover:ring-marby-red" aria-label="{{ $category->name }}">
                                <img src="{{ $category->imageUrl() }}" alt="" loading="lazy" decoding="async" class="max-h-full max-w-full object-contain">
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>

    <div class="bg-marby-darker">
        <div class="container-marby flex flex-col items-center gap-3 py-6 text-xs sm:flex-row sm:justify-between">
            <span>&copy; {{ now()->year }} <a href="{{ route('home') }}" class="text-marby-red hover:text-white">Marby Food Ventures</a>. All rights reserved.</span>
            <img src="{{ asset('images/logo.png') }}" alt="Marby" class="h-8 w-auto" width="206" height="139" loading="lazy">
        </div>
    </div>
</footer>

{{-- Back to top --}}
<a href="#main"
   x-data="{ show: false }"
   @scroll.window.passive="show = window.scrollY > 600"
   x-show="show" x-transition.opacity x-cloak
   class="fixed right-21 bottom-5 z-30 inline-flex size-11 sm:right-24 sm:bottom-7 items-center justify-center rounded-full bg-marby-red text-white shadow-marby transition hover:bg-marby-red-deep"
   aria-label="Back to top">
    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5M6 11l6-6 6 6"/></svg>
</a>
