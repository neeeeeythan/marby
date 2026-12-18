@php
    $features = [
        ['title' => 'Quality Ingredients', 'text' => 'Carefully chosen ingredients for consistent taste in every batch.', 'icon' => 'M4 10c0-3.3 3.6-6 8-6s8 2.7 8 6c0 1.1-.9 2-2 2v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7c-1.1 0-2-.9-2-2z'],
        ['title' => 'Traditional Recipes', 'text' => 'Time-tested recipes that Filipino families have loved since 1976.', 'icon' => 'M6 2h12a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm2 4v2h8V6zm0 4v2h8v-2zm0 4v2h5v-2z'],
        ['title' => 'Wide Product Range', 'text' => 'Bread, pastries, biscuits, hopia, frozen goods and more.', 'icon' => 'M3 3h8v8H3zm10 0h8v8h-8zM3 13h8v8H3zm10 0h8v8h-8z'],
        ['title' => 'Bulk Orders', 'text' => 'Ask us about bulk and reseller orders for your store or event.', 'icon' => 'M1 4h14v11H1zm14 4h4l4 4v3h-8zM5.5 16a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zm13 0a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5z'],
    ];
@endphp
<section class="container-marby py-20 sm:py-28">
    <div class="grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
        <div data-reveal="left">
            <p class="eyebrow">Why Marby</p>
            <h2 class="mt-3 text-3xl leading-tight font-bold sm:text-5xl">What Makes Our Baking Special?</h2>
            <p class="mt-6 leading-relaxed text-marby-muted">Every Marby product is made with the same care we started with in 1976. Here is what you can expect from every pack.</p>

            <div data-reveal-stagger="100" class="mt-10 grid gap-x-8 gap-y-9 sm:grid-cols-2">
                @foreach ($features as $feature)
                    <div class="group">
                        <div class="flex items-center gap-3">
                            <span class="btn-square bg-marby-red text-white shadow-marby transition duration-700 group-hover:rotate-[360deg] group-hover:bg-marby-dark">
                                <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $feature['icon'] }}"/></svg>
                            </span>
                            <h3 class="text-lg font-bold">{{ $feature['title'] }}</h3>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-marby-muted">{{ $feature['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div data-reveal="frame" class="img-twice px-2 sm:px-6">
            <img src="{{ $slides->get(2)?->imageUrl() ?? asset('images/about.jpg') }}" alt="Marby baked goods" loading="lazy" decoding="async"
                 class="aspect-[3/4] w-full rounded-2xl object-cover shadow-marby">
            <img src="{{ $slides->get(3)?->imageUrl() ?? asset('images/og-image.jpg') }}" alt="Marby baked goods" loading="lazy" decoding="async"
                 class="aspect-[3/4] w-full rounded-2xl object-cover shadow-marby">
        </div>
    </div>
</section>
