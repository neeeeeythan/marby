<footer class="mt-auto bg-marby-cocoa text-marby-cream/80">
    <div data-reveal-stagger="70" class="container-marby grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <a href="{{ route('home') }}" class="inline-block rounded-2xl bg-marby-paper p-3">
                <img src="{{ asset('images/logo.png') }}" alt="Marby" class="h-12 w-auto" width="206" height="139" loading="lazy">
            </a>
            <p class="mt-5 max-w-60 text-sm leading-relaxed">Quality baking traditions, crafted for Filipino families since 1976.</p>
            <div class="mt-5 flex gap-3">
                @if ($siteSettings['facebook_url'])
                    <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Marby on Facebook" class="inline-flex size-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-marby-red hover:text-white">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 9h3l.5-3H14V4.5c0-.9.3-1.5 1.6-1.5H17V.3C16.7.2 15.6 0 14.4 0 11.9 0 10 1.5 10 4.3V6H7v3h3v9h4z"/></svg>
                    </a>
                @endif
                @if ($siteSettings['instagram_url'])
                    <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Marby on Instagram" class="inline-flex size-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-marby-red hover:text-white">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                @endif
            </div>
        </div>

        <div>
            <h2 class="font-serif text-lg text-white">Explore</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="{{ route('home') }}#products" class="hover:text-marby-gold-soft">Our Products</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-marby-gold-soft">About Us</a></li>
                <li><a href="{{ route('timeline') }}" class="hover:text-marby-gold-soft">Our Story</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-marby-gold-soft">Contact</a></li>
            </ul>
        </div>

        <div>
            <h2 class="font-serif text-lg text-white">Products</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($footerCategories as $category)
                    <li><a href="{{ route('home') }}#products" class="hover:text-marby-gold-soft">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="font-serif text-lg text-white">Get in Touch</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @if ($siteSettings['contact_phone'])
                    <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['contact_phone']) }}" class="hover:text-marby-gold-soft">{{ $siteSettings['contact_phone'] }}</a></li>
                @endif
                @if ($siteSettings['contact_email'])
                    <li><a href="mailto:{{ $siteSettings['contact_email'] }}" class="break-all hover:text-marby-gold-soft">{{ $siteSettings['contact_email'] }}</a></li>
                @endif
                @if ($siteSettings['contact_address'])
                    <li>{{ $siteSettings['contact_address'] }}</li>
                @endif
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-marby flex flex-col gap-2 py-6 text-xs sm:flex-row sm:justify-between">
            <span>&copy; {{ now()->year }} Marby Food Ventures. All rights reserved.</span>
            <span>{{ $siteSettings['site_tagline'] }}</span>
        </div>
    </div>
</footer>
