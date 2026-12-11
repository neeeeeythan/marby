@php
    $names = $products->pluck('name')->take(6)->implode(', ');
    $description = $products->isNotEmpty()
        ? "Marby {$category->name}: {$names}. Quality Filipino baked goods since 1976."
        : "Marby {$category->name}. Quality Filipino baked goods since 1976.";

    $itemList = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'Marby '.$category->name,
        'numberOfItems' => $products->count(),
        'itemListElement' => $products->values()->map(fn ($product, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'url' => route('category', $category->slug).'#'.$product->slug,
            'item' => array_filter([
                '@type' => 'Product',
                'name' => $product->name,
                'image' => $product->imageUrl(),
                'description' => $product->description ?: null,
                'brand' => ['@type' => 'Brand', 'name' => 'Marby'],
                'category' => $category->name,
                'offers' => ($product->show_price && $product->price !== null) ? [
                    '@type' => 'Offer',
                    'price' => number_format((float) $product->price, 2, '.', ''),
                    'priceCurrency' => 'PHP',
                    'availability' => 'https://schema.org/InStock',
                ] : null,
            ]),
        ])->all(),
    ];
@endphp
<x-layouts.app
    :title="$category->name.' | '.config('app.name')"
    :description="$description"
    :image="$category->imageUrl()"
    :breadcrumbs="[
        ['name' => 'Products', 'url' => route('home').'#products'],
        ['name' => $category->name, 'url' => route('category', $category->slug)],
    ]"
>
    <x-slot:head>
        <script type="application/ld+json" nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">{!! json_encode($itemList, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    </x-slot:head>

    <section class="bg-marby-cream">
        <div class="container-marby py-12 sm:py-16">
            <nav aria-label="Breadcrumb" class="anim-in text-sm">
                <ol class="flex flex-wrap items-center gap-1.5 text-marby-muted" role="list">
                    <li><a href="{{ route('home') }}" class="hover:text-marby-red">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('home') }}#products" class="hover:text-marby-red">Products</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-semibold text-marby-cocoa">{{ $category->name }}</li>
                </ol>
            </nav>
            <h1 style="--d:80ms" class="anim-in mt-4 text-4xl font-semibold sm:text-5xl">{{ $category->name }}</h1>
            <p style="--d:160ms" class="anim-in mt-3 text-marby-muted">
                {{ $products->count() }} {{ Str::plural('product', $products->count()) }} from the Marby bakery.
            </p>
        </div>
    </section>

    <section class="container-marby py-12 sm:py-16">
        @if ($products->isEmpty())
            <p class="py-12 text-center text-marby-muted">Products for this category are coming soon.</p>
        @else
            <ul data-reveal-stagger class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" role="list">
                @foreach ($products as $product)
                    <li id="{{ $product->slug }}" class="scroll-mt-24">
                        <article class="flex h-full flex-col overflow-hidden rounded-3xl bg-white ring-1 ring-marby-gold-soft/50">
                            <div class="flex aspect-[4/3] items-center justify-center bg-marby-cream p-5">
                                @if ($product->imageUrl())
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                                         width="1200" height="900"
                                         @if ($loop->index >= 3) loading="lazy" @endif decoding="async"
                                         class="h-auto max-h-full w-auto max-w-full object-contain">
                                @else
                                    <img src="{{ asset('images/logo.png') }}" alt="" width="200" height="200" loading="lazy" class="w-1/3 opacity-30">
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col gap-2 p-5 sm:p-6">
                                <h2 class="text-xl font-semibold">{{ $product->name }}</h2>
                                @if ($product->unit)
                                    <p class="text-sm text-marby-muted">{{ $product->unit }}</p>
                                @endif
                                @if ($product->description)
                                    <p class="text-sm leading-relaxed">{{ $product->description }}</p>
                                @endif
                                @if ($product->ingredients)
                                    <p class="text-sm leading-relaxed text-marby-muted"><span class="font-semibold text-marby-cocoa">Ingredients:</span> {{ $product->ingredients }}</p>
                                @endif
                                @if ($product->displayPrice())
                                    <p class="mt-auto pt-2 text-lg font-bold text-marby-red">{{ $product->displayPrice() }}</p>
                                @endif
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($otherCategories->isNotEmpty())
            <div data-reveal class="mt-16 border-t border-marby-gold-soft/50 pt-10">
                <h2 class="text-2xl font-semibold">More from Marby</h2>
                <ul class="mt-5 flex flex-wrap gap-3" role="list">
                    @foreach ($otherCategories as $other)
                        <li><a href="{{ route('category', $other->slug) }}" class="btn-marby-outline">{{ $other->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>
</x-layouts.app>
