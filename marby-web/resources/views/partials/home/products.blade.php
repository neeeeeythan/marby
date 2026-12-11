<section id="products" x-data="productBrowser({{ $perSlide }})" class="container-marby py-16 sm:py-20 lg:py-24">
    <script type="application/json" id="product-catalog">@json($catalog)</script>

    <div data-reveal class="mx-auto max-w-2xl text-center">
        <p class="eyebrow">What We Bake</p>
        <h2 class="mt-3 text-3xl font-semibold sm:text-4xl">Our Products</h2>
        <p class="mt-4 text-marby-muted">A full range of baked goods crafted with the same care and quality since day one. Tap a category to see its products.</p>
    </div>

    <ul data-reveal-stagger class="mt-10 grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-3" role="list">
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('category', $category->slug) }}"
                        @click.prevent="openCategory(@js($category->slug))"
                        class="group flex h-full w-full flex-col overflow-hidden rounded-3xl bg-white text-left ring-1 ring-marby-gold-soft/50 transition duration-300 hover:-translate-y-1 hover:shadow-marby hover:ring-marby-red/30 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-marby-red"
                        aria-haspopup="dialog">
                    <span class="flex aspect-[4/3] w-full items-center justify-center bg-marby-cream p-4 sm:p-6">
                        @if ($category->imageUrl())
                            <img src="{{ $category->imageUrl() }}" alt="" loading="lazy" decoding="async"
                                 class="max-h-full max-w-full object-contain transition duration-500 group-hover:scale-105">
                        @else
                            <img src="{{ asset('images/logo.png') }}" alt="" loading="lazy" class="w-1/3 opacity-30">
                        @endif
                    </span>
                    <span class="flex flex-1 flex-col gap-1 p-4 sm:p-5">
                        <span class="font-serif text-lg font-semibold text-marby-cocoa sm:text-xl">{{ $category->name }}</span>
                        <span class="text-xs text-marby-muted sm:text-sm">{{ $category->activeProducts->count() }} {{ Str::plural('product', $category->activeProducts->count()) }}</span>
                        <span class="mt-auto inline-flex items-center gap-1 pt-2 text-sm font-bold text-marby-red">
                            View products
                            <svg class="size-4 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>

    @include('partials.home.product-modal')
</section>
