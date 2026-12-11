@php($years = now()->year - 1976)
<section class="relative overflow-hidden bg-marby-cream">
    {{-- soft decorative glow --}}
    <div class="pointer-events-none absolute -top-32 -right-32 size-96 rounded-full bg-marby-gold-soft/30 blur-3xl" aria-hidden="true"></div>

    <div class="container-marby relative grid items-center gap-10 py-12 sm:py-16 lg:grid-cols-12 lg:gap-12 lg:py-24">
        <div class="lg:col-span-6">
            <p class="eyebrow anim-in inline-flex items-center gap-2">
                <span class="size-2 rounded-full bg-marby-red" aria-hidden="true"></span>
                Filipino Baking Heritage
            </p>
            <h1 class="anim-in mt-4 text-4xl leading-[1.1] font-semibold sm:text-5xl lg:text-6xl">
                Freshly baked <em class="text-marby-red">tradition</em>, since 1976.
            </h1>
            <p style="--d:240ms" class="anim-in mt-5 max-w-xl text-base leading-relaxed text-marby-muted sm:text-lg">
                From everyday bread to festive hopia and pastries, Marby has been crafting quality baked goods loved by Filipino families for nearly five decades.
            </p>
            <div style="--d:360ms" class="anim-in mt-8 flex flex-wrap gap-3">
                <a href="#products" class="btn-marby">Explore Our Products</a>
                <a href="{{ route('timeline') }}" class="btn-marby-outline">Our Story</a>
            </div>
            <dl style="--d:480ms" class="anim-in mt-10 flex flex-wrap gap-x-10 gap-y-4">
                <div class="flex flex-col-reverse">
                    <dt class="text-xs font-semibold tracking-wider text-marby-muted uppercase">Established</dt>
                    <dd class="font-serif text-3xl font-semibold text-marby-cocoa">1976</dd>
                </div>
                <div class="flex flex-col-reverse">
                    <dt class="text-xs font-semibold tracking-wider text-marby-muted uppercase">Product Lines</dt>
                    <dd class="font-serif text-3xl font-semibold text-marby-cocoa">{{ $categories->count() }}</dd>
                </div>
                <div class="flex flex-col-reverse">
                    <dt class="text-xs font-semibold tracking-wider text-marby-muted uppercase">Years of Craft</dt>
                    <dd class="font-serif text-3xl font-semibold text-marby-cocoa">{{ $years }}</dd>
                </div>
            </dl>
        </div>

        @if ($slides->isNotEmpty())
            <div class="anim-zoom-in lg:col-span-6">
                <section
                    x-data="heroCarousel({{ $slides->count() }})"
                    @mouseenter="hold(true)" @mouseleave="hold(false)"
                    @focusin="hold(true)" @focusout="hold(false)"
                    @touchstart.passive="touchStart($event)" @touchend="touchEnd($event)"
                    @keydown.left="prev()" @keydown.right="next()"
                    class="relative aspect-[4/3] overflow-hidden rounded-[1.75rem] bg-marby-cocoa shadow-marby lg:aspect-[5/4]"
                    aria-roledescription="carousel"
                    aria-label="Featured Marby products"
                >
                    <div class="absolute inset-0" aria-live="polite">
                        @foreach ($slides as $i => $slide)
                            <div
                                class="absolute inset-0 transition-opacity duration-700 ease-out motion-reduce:transition-none"
                                :class="current === {{ $i }} ? 'opacity-100 z-10' : 'opacity-0 z-0'"
                                :inert="current !== {{ $i }}"
                                :aria-hidden="(current !== {{ $i }}).toString()"
                                role="group"
                                aria-roledescription="slide"
                                aria-label="{{ $i + 1 }} of {{ $slides->count() }}"
                                @if ($i > 0) inert aria-hidden="true" @endif
                            >
                                @if ($slide->link_url)<a href="{{ $slide->link_url }}" class="block size-full">@endif
                                <img
                                    @if ($i === 0) src="{{ $slide->imageUrl() }}" @else data-src="{{ $slide->imageUrl() }}" @endif
                                    data-slide="{{ $i }}"
                                    width="1200" height="900"
                                    alt="{{ $slide->alt_text }}"
                                    class="slide-zoom size-full object-cover"
                                    :class="current === {{ $i }} ? 'scale-100' : 'scale-110'"
                                    @if ($i === 0) fetchpriority="high" @endif
                                    decoding="async"
                                >
                                @if ($slide->link_url)</a>@endif
                            </div>
                        @endforeach
                    </div>

                    @if ($slides->count() > 1)
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-20 h-24 bg-gradient-to-t from-black/45 to-transparent" aria-hidden="true"></div>

                        <div class="absolute inset-x-0 bottom-0 z-30 flex items-center justify-between gap-3 p-4 sm:p-5">
                            <div class="flex items-center gap-2">
                                @foreach ($slides as $i => $slide)
                                    <button type="button" @click="go({{ $i }})"
                                            class="h-2.5 rounded-full bg-white/60 transition-all hover:bg-white"
                                            :class="current === {{ $i }} ? 'w-7 !bg-white' : 'w-2.5'"
                                            :aria-current="(current === {{ $i }}).toString()"
                                            aria-label="Show slide {{ $i + 1 }}"></button>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" @click="toggle()" class="inline-flex size-10 items-center justify-center rounded-full bg-white/90 text-marby-cocoa transition hover:bg-white" :aria-label="playing ? 'Pause slideshow' : 'Play slideshow'">
                                    <svg x-show="playing" class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5h3v14H7zM14 5h3v14h-3z"/></svg>
                                    <svg x-show="! playing" x-cloak class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                </button>
                                <button type="button" @click="prev()" class="inline-flex size-10 items-center justify-center rounded-full bg-white/90 text-marby-cocoa transition hover:bg-white" aria-label="Previous slide">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                                </button>
                                <button type="button" @click="next()" class="inline-flex size-10 items-center justify-center rounded-full bg-white/90 text-marby-cocoa transition hover:bg-white" aria-label="Next slide">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </section>
            </div>
        @endif
    </div>
</section>
