@php($phone = \App\Support\Settings::get('contact_phone'))
<section id="products" x-data="productBrowser({{ $perSlide }})" class="container-marby">
    <script type="application/json" id="product-catalog">@json($catalog)</script>

    <div class="rounded-3xl bg-marby-light px-4 pb-16 sm:px-8 sm:pb-20 lg:px-12">
        {{-- Red banner hanging from the top of the band --}}
        <div data-reveal class="relative -top-px flex flex-col items-start justify-between gap-6 overflow-hidden rounded-b-3xl bg-marby-red px-6 py-10 text-white sm:px-10 lg:flex-row lg:items-center">
            <svg class="anim-bob pointer-events-none absolute -right-10 -bottom-16 size-64 text-white/10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 10c0-3.3 3.6-6 8-6s8 2.7 8 6c0 1.1-.9 2-2 2v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7c-1.1 0-2-.9-2-2z"/></svg>
            <h2 class="relative max-w-lg text-3xl leading-tight font-bold !text-white sm:text-5xl">The Taste of Home in Every Bite</h2>
            <div class="relative flex items-center gap-4">
                @if ($phone)
                    <svg class="size-12 shrink-0 sm:size-14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>
                    <div>
                        <p class="font-bold">Call Us</p>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-xl font-bold whitespace-nowrap sm:text-3xl">{{ $phone }}</a>
                    </div>
                @else
                    <a href="{{ route('contact') }}" class="btn-marby !bg-white !text-marby-red hover:!bg-marby-dark hover:!text-white">Get in Touch</a>
                @endif
            </div>
        </div>

        <div data-reveal class="mx-auto mt-16 max-w-xl text-center">
            <p class="eyebrow">Our Products</p>
            <h2 class="mt-3 text-3xl leading-tight font-bold sm:text-5xl">Explore Our Range of Baked Goods</h2>
        </div>

        <ul data-reveal-stagger class="mt-10 grid grid-cols-2 gap-3 sm:mt-12 sm:gap-6 lg:grid-cols-3" role="list">
            @foreach ($categories as $category)
                @php($count = $category->activeProducts->count())
                <li>
                    <a href="{{ route('category', $category->slug) }}"
                       @click.prevent="openCategory(@js($category->slug))"
                       class="group flex h-full flex-col overflow-hidden rounded-2xl bg-white text-center transition duration-300 hover:-translate-y-1 hover:shadow-marby focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-marby-red"
                       aria-haspopup="dialog">
                        <span class="block p-3 pb-0 sm:p-6 sm:pb-2">
                            <span class="inline-block rounded-full border border-marby-red px-2.5 py-0.5 text-[11px] sm:px-3 sm:text-xs font-semibold text-marby-red">{{ $count }} {{ Str::plural('product', $count) }}</span>
                            <span class="mt-2 block font-serif text-lg font-bold sm:mt-3 sm:text-2xl text-marby-dark">{{ $category->name }}</span>
                        </span>
                        <span class="relative mt-auto flex aspect-[4/3] items-center justify-center p-3 sm:p-6">
                            @if ($category->imageUrl())
                                <img src="{{ $category->imageUrl() }}" alt="" loading="lazy" decoding="async"
                                     class="max-h-full max-w-full object-contain transition duration-500 group-hover:scale-110">
                            @else
                                <img src="{{ asset('images/logo.png') }}" alt="" loading="lazy" class="w-1/3 opacity-30">
                            @endif
                            {{-- Hover overlay --}}
                            <span class="absolute inset-0 flex items-center justify-center bg-marby-dark/70 opacity-0 transition duration-300 group-hover:opacity-100 group-focus-visible:opacity-100" aria-hidden="true">
                                <span class="inline-flex items-center gap-2 rounded-full border-2 border-white px-5 py-2 text-sm font-bold text-white">
                                    View products
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                            </span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    @include('partials.home.product-modal')
</section>
