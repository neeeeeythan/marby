{{-- Full-width hero carousel with dark overlay and left-aligned copy --}}
<section
    x-data="heroCarousel({{ max($slides->count(), 1) }})"
    @mouseenter="hold(true)" @mouseleave="hold(false)"
    @focusin="hold(true)" @focusout="hold(false)"
    @touchstart.passive="touchStart($event)" @touchend="touchEnd($event)"
    @keydown.left="prev()" @keydown.right="next()"
    class="relative isolate h-[34rem] overflow-hidden bg-marby-dark sm:h-[38rem] lg:h-[calc(100svh-7.75rem)] lg:min-h-[36rem] lg:max-h-[52rem]"
    aria-roledescription="carousel"
    aria-label="Featured Marby products"
>
    {{-- Slides --}}
    <div data-parallax="0.4" class="absolute inset-0 -z-10 will-change-transform">
        @forelse ($slides as $i => $slide)
            <div
                class="absolute inset-0 transition-opacity duration-1000 ease-out motion-reduce:transition-none"
                :class="current === {{ $i }} ? 'opacity-100' : 'opacity-0'"
                role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ $slides->count() }}"
                @if ($i > 0) aria-hidden="true" @endif
                :aria-hidden="(current !== {{ $i }}).toString()"
            >
                <img
                    @if ($i === 0) src="{{ $slide->imageUrl() }}" @else data-src="{{ $slide->imageUrl() }}" @endif
                    data-slide="{{ $i }}"
                    width="1200" height="660"
                    alt="{{ $slide->alt_text }}"
                    class="slide-zoom size-full object-cover"
                    :class="current === {{ $i }} ? 'scale-110' : 'scale-100'"
                    @if ($i === 0) fetchpriority="high" @endif
                    decoding="async"
                >
            </div>
        @empty
            <img src="{{ asset('images/about.jpg') }}" alt="" class="size-full object-cover">
        @endforelse
        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/30" aria-hidden="true"></div>
    </div>

    {{-- Copy --}}
    <div class="container-marby flex h-full items-center">
        <div data-scroll-fade class="max-w-2xl pb-10">
            <p class="eyebrow anim-in">{{ \App\Support\Settings::get('site_tagline') }}</p>
            <h1 class="mt-4 text-4xl leading-[1.08] font-bold !text-white sm:text-6xl lg:text-7xl">
                @foreach (explode(' ', 'Freshly Baked Tradition Since 1976') as $w => $word)
                    <span class="word-mask"><span style="--d:{{ 150 + $w * 90 }}ms">{{ $word }}</span></span>
                @endforeach
            </h1>
            <p style="--d:620ms" class="anim-in mt-5 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                From everyday bread to hopia, pastries and biscuits, Marby has been baking for Filipino families for nearly five decades.
            </p>
            <div style="--d:760ms" class="anim-in mt-8 flex flex-wrap gap-3">
                <a href="#products" class="btn-marby px-8 py-3.5">Explore Our Products</a>
                <a href="{{ route('timeline') }}" class="inline-flex items-center justify-center rounded-full border-2 border-white/60 px-8 py-3 text-sm font-bold tracking-wide text-white transition hover:border-white hover:bg-white hover:text-marby-dark">Our Story</a>
            </div>
        </div>
    </div>

    {{-- Notched arrow tab at the bottom, like a bakery label --}}
    @if ($slides->count() > 1)
        <div class="absolute bottom-0 left-1/2 flex -translate-x-1/2 items-end">
            <div class="flex items-center gap-1 rounded-t-2xl bg-marby-paper px-3 pt-2 pb-1">
                <button type="button" @click="prev()" class="inline-flex size-10 items-center justify-center rounded-full text-marby-red transition hover:bg-marby-red hover:text-white" aria-label="Previous slide">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                </button>
                <button type="button" @click="toggle()" class="inline-flex size-10 items-center justify-center rounded-full text-marby-dark transition hover:bg-marby-light" :aria-label="playing ? 'Pause slideshow' : 'Play slideshow'">
                    <svg x-show="playing" class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5h3v14H7zM14 5h3v14h-3z"/></svg>
                    <svg x-show="! playing" x-cloak class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                </button>
                <button type="button" @click="next()" class="inline-flex size-10 items-center justify-center rounded-full text-marby-red transition hover:bg-marby-red hover:text-white" aria-label="Next slide">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>
                </button>
            </div>
        </div>

        <div class="absolute right-5 bottom-6 hidden items-center gap-2 sm:flex">
            @foreach ($slides as $i => $slide)
                <button type="button" @click="go({{ $i }})"
                        class="relative h-2 overflow-hidden rounded-full bg-white/40 transition-all duration-500 hover:bg-white/70"
                        :class="current === {{ $i }} ? 'w-12' : 'w-2'"
                        :aria-current="(current === {{ $i }}).toString()"
                        aria-label="Show slide {{ $i + 1 }}">
                    {{-- Timer bar: re-created on every tick so its fill animation restarts --}}
                    <template x-for="t in (current === {{ $i }} ? [tick] : [])" :key="t">
                        <span class="absolute inset-0 origin-left rounded-full bg-marby-red"
                              :class="playing ? 'hero-progress' + (running() ? '' : ' is-paused') : ''"
                              :style="`--hero-interval:${interval}ms`"></span>
                    </template>
                </button>
            @endforeach
        </div>
    @endif
</section>
