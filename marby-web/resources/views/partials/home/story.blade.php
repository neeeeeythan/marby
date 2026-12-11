<section class="relative overflow-hidden bg-marby-maroon text-marby-cream">
    <div class="container-marby grid items-center gap-10 py-16 sm:py-20 lg:grid-cols-2 lg:gap-16 lg:py-24">
        <div data-reveal="left">
            <p class="eyebrow !text-marby-gold-soft">Our Heritage</p>
            <h2 class="mt-3 text-3xl font-semibold !text-white sm:text-4xl">Baking quality into every Filipino home.</h2>
            <p class="mt-5 leading-relaxed text-marby-cream/85">For nearly five decades, Marby Food Ventures has been a trusted name in Filipino baking, combining traditional recipes with consistent quality. What began in 1976 continues today: honest ingredients, time-tested craft and products families return to again and again.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('about') }}" class="btn-marby !bg-white !text-marby-maroon hover:!bg-marby-cream">About Us</a>
                <a href="{{ route('timeline') }}" class="inline-flex items-center gap-2 rounded-full border-2 border-white/40 px-6 py-2.5 text-sm font-bold text-white transition hover:border-white">See our timeline</a>
            </div>
        </div>
        <div data-reveal="right" style="--reveal-delay:150ms" class="relative">
            <img src="{{ asset('images/about.jpg') }}" alt="Marby products enjoyed at the table" loading="lazy" decoding="async"
                 class="aspect-[4/3] w-full rounded-[1.75rem] object-cover shadow-2xl">
            <div class="anim-float absolute -bottom-6 left-6 flex flex-col items-center rounded-2xl bg-marby-gold px-6 py-4 text-marby-cocoa shadow-xl sm:-left-6">
                <span class="font-serif text-3xl font-bold">1976</span>
                <span class="text-xs font-bold tracking-wider uppercase">Est. &middot; Quality Baking</span>
            </div>
        </div>
    </div>
</section>
