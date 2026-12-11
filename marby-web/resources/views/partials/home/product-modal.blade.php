{{-- Category modal: product grid (paged) and product detail view. Driven by productBrowser(). --}}
<template x-teleport="body">
    <div x-show="open" x-cloak
         class="fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-6"
         @keydown.escape.prevent.stop="close()">

        {{-- Backdrop --}}
        <div x-show="open" x-transition.opacity.duration.300ms
             class="absolute inset-0 bg-marby-cocoa/70 backdrop-blur-sm"
             @click="close()" aria-hidden="true"></div>

        {{-- Panel --}}
        <div x-show="open"
             x-trap.inert.noscroll="open"
             x-transition:enter="transition duration-300 ease-out"
             x-transition:enter-start="translate-y-8 opacity-0 sm:translate-y-4 sm:scale-95"
             x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
             x-transition:leave="transition duration-200 ease-in"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="translate-y-8 opacity-0 sm:translate-y-4"
             role="dialog" aria-modal="true"
             :aria-labelledby="product ? 'product-modal-product-title' : 'product-modal-title'"
             class="relative flex max-h-[92dvh] w-full max-w-5xl flex-col overflow-hidden rounded-t-[1.75rem] bg-marby-paper shadow-2xl sm:rounded-[1.75rem]">

            {{-- Header bar --}}
            <div class="flex items-center gap-3 border-b border-marby-gold-soft/40 px-5 py-4 sm:px-7">
                <button type="button" x-show="product" @click="back()"
                        class="-ml-2 inline-flex items-center gap-1 rounded-full px-3 py-2 text-sm font-bold text-marby-red hover:bg-marby-cream">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                    <span>Back<span class="sr-only"> to <span x-text="category?.name"></span></span></span>
                </button>
                <p x-show="! product" class="eyebrow">Our Products</p>
                <button type="button" @click="close()"
                        class="-mr-2 ml-auto inline-flex size-10 items-center justify-center rounded-full text-marby-cocoa hover:bg-marby-cream"
                        aria-label="Close">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <div x-ref="scroller" class="min-h-0 flex-1 overflow-y-auto overscroll-contain">
                {{-- GRID VIEW --}}
                <div x-show="! product" class="px-5 pt-5 pb-6 sm:px-7 sm:pt-6">
                    <div class="flex flex-wrap items-end justify-between gap-2">
                        <h2 id="product-modal-title" x-ref="categoryHeading" tabindex="-1"
                            class="text-3xl font-semibold outline-none sm:text-4xl" x-text="category?.name"></h2>
                        <p class="text-sm text-marby-muted" x-show="category">
                            <span x-text="category?.products.length"></span>
                            <span x-text="category?.products.length === 1 ? 'product' : 'products'"></span>
                        </p>
                    </div>

                    <p x-show="category && category.products.length === 0" class="py-16 text-center text-marby-muted">
                        No products in this category yet. Please check back soon.
                    </p>

                    {{-- Slides --}}
                    <div class="-mx-1 mt-4 overflow-hidden px-1 py-1" @touchstart.passive="touchStart($event)" @touchend="touchEnd($event)">
                        <div class="flex transition-transform duration-500 ease-out motion-reduce:transition-none"
                             :style="`transform: translateX(-${page * 100}%)`">
                            <template x-for="(items, p) in pages" :key="category.slug + '-' + p">
                                <ul class="grid w-full shrink-0 grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5"
                                    role="list" :inert="p !== page" :aria-hidden="(p !== page).toString()">
                                    <template x-for="item in items" :key="item.slug">
                                        <li>
                                            <button type="button" @click="openProduct(item.slug)"
                                                    class="group flex h-full w-full flex-col overflow-hidden rounded-2xl bg-white text-left ring-1 ring-marby-gold-soft/50 transition hover:-translate-y-0.5 hover:shadow-marby focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marby-red">
                                                <span class="flex aspect-[4/3] w-full items-center justify-center bg-marby-cream p-3 lg:aspect-[16/9]">
                                                    <img x-show="item.image" :src="item.image" alt="" loading="lazy" decoding="async"
                                                         class="max-h-full max-w-full object-contain transition duration-500 group-hover:scale-105">
                                                    <img x-show="! item.image" src="{{ asset('images/logo.png') }}" alt="" class="w-1/3 opacity-30">
                                                </span>
                                                <span class="flex flex-1 flex-col gap-0.5 p-3 sm:p-4">
                                                    <span class="font-serif font-semibold leading-snug text-marby-cocoa sm:text-lg" x-text="item.name"></span>
                                                    <span class="text-xs text-marby-muted sm:text-sm" x-text="item.unit" x-show="item.unit"></span>
                                                    <span class="mt-auto pt-2 text-sm font-bold text-marby-red" x-text="item.price" x-show="item.price"></span>
                                                </span>
                                            </button>
                                        </li>
                                    </template>
                                </ul>
                            </template>
                        </div>
                    </div>

                    {{-- Pager --}}
                    <div x-show="pages.length > 1" class="mt-6 flex items-center justify-between gap-4">
                        <button type="button" @click="prevPage()" :disabled="page === 0"
                                class="inline-flex size-11 items-center justify-center rounded-full border border-marby-gold-soft bg-white text-marby-cocoa transition hover:border-marby-red hover:text-marby-red disabled:pointer-events-none disabled:opacity-40"
                                aria-label="Previous products">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                        </button>
                        <div class="flex items-center gap-2">
                            <template x-for="(items, p) in pages" :key="'dot-' + p">
                                <button type="button" @click="page = p"
                                        class="h-2.5 rounded-full bg-marby-gold-soft transition-all"
                                        :class="page === p ? 'w-7 !bg-marby-red' : 'w-2.5'"
                                        :aria-label="`Page ${p + 1} of ${pages.length}`"
                                        :aria-current="(page === p).toString()"></button>
                            </template>
                        </div>
                        <button type="button" @click="nextPage()" :disabled="page >= pages.length - 1"
                                class="inline-flex size-11 items-center justify-center rounded-full border border-marby-gold-soft bg-white text-marby-cocoa transition hover:border-marby-red hover:text-marby-red disabled:pointer-events-none disabled:opacity-40"
                                aria-label="Next products">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>
                        </button>
                    </div>
                    <p class="sr-only" aria-live="polite" x-text="pages.length > 1 ? `Page ${page + 1} of ${pages.length}` : ''"></p>
                </div>

                {{-- DETAIL VIEW --}}
                <template x-if="product">
                    <article class="grid gap-6 px-5 pt-5 pb-8 sm:px-7 sm:pt-6 md:grid-cols-2 md:gap-10">
                        <div class="flex aspect-square items-center justify-center rounded-3xl bg-marby-cream p-6">
                            <img x-show="product.image" :src="product.image" :alt="product.name" class="max-h-full max-w-full object-contain">
                            <img x-show="! product.image" src="{{ asset('images/logo.png') }}" alt="" class="w-1/3 opacity-30">
                        </div>
                        <div class="flex flex-col">
                            <p class="eyebrow" x-text="category.name"></p>
                            <h2 id="product-modal-product-title" x-ref="productHeading" tabindex="-1"
                                class="mt-2 text-3xl leading-tight font-semibold outline-none sm:text-4xl" x-text="product.name"></h2>
                            <p x-show="product.unit" class="mt-2 text-marby-muted" x-text="product.unit"></p>
                            <p x-show="product.price" class="mt-4 font-serif text-3xl font-semibold text-marby-red" x-text="product.price"></p>

                            <p x-show="product.description" class="mt-5 leading-relaxed whitespace-pre-line" x-text="product.description"></p>

                            <div x-show="product.ingredients" class="mt-6 rounded-2xl bg-marby-cream p-5">
                                <h3 class="text-sm font-bold tracking-wider text-marby-cocoa uppercase font-sans">Ingredients</h3>
                                <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-marby-ink/80" x-text="product.ingredients"></p>
                            </div>

                            <div class="mt-8 flex flex-wrap gap-3">
                                <button type="button" @click="back()" class="btn-marby-outline">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                                    <span x-text="`Back to ${category.name}`"></span>
                                </button>
                                <a href="{{ route('contact') }}" class="btn-marby">Ask about this product</a>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </div>
</template>
