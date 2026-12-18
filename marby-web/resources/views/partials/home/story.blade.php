{{-- About: two overlapping photos + heritage copy --}}
<section class="container-marby py-20 sm:py-28">
    <div class="grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
        <div data-reveal="frame" class="img-twice px-2 sm:px-6">
            <img src="{{ asset('images/about.jpg') }}" alt="Marby peanut butter on toast" loading="lazy" decoding="async"
                 class="aspect-[3/4] w-full rounded-2xl object-cover shadow-marby">
            <img src="{{ $slides->get(1)?->imageUrl() ?? asset('images/og-image.jpg') }}" alt="Marby baked goods" loading="lazy" decoding="async"
                 class="aspect-[3/4] w-full rounded-2xl object-cover shadow-marby">
        </div>

        <div data-reveal="right" style="--reveal-delay:150ms">
            <p class="eyebrow">About Us</p>
            <h2 class="mt-3 text-3xl leading-tight font-bold sm:text-5xl">Baking Quality Into Every Filipino Home</h2>
            <p class="mt-6 leading-relaxed text-marby-muted">For nearly five decades, Marby Food Ventures has been a trusted name in Filipino baking, combining traditional recipes with consistent quality.</p>
            <p class="mt-4 leading-relaxed text-marby-muted">What began in 1976 continues today: honest ingredients, time-tested craft and products families return to again and again.</p>

            <ul class="mt-6 grid gap-3 text-sm font-semibold text-marby-dark sm:grid-cols-2" role="list">
                @foreach (['Quality Ingredients', 'Traditional Recipes', 'Baked Since 1976', 'Loved by Filipino Families'] as $point)
                    <li class="flex items-center gap-2">
                        <svg class="size-4 shrink-0 text-marby-red" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12l5 5L20 7"/></svg>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>

            <a href="{{ route('about') }}" class="btn-marby mt-8 px-8 py-3.5">Read More</a>
        </div>
    </div>
</section>
