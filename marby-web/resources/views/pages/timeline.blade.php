<x-layouts.app page="timeline" :breadcrumbs="[['name' => 'Company Timeline', 'url' => route('timeline')]]">
    @include('partials.page-hero', [
        'eyebrow' => 'Our Story',
        'heading' => 'Company Timeline',
        'current' => 'Our Story',
        'bannerImage' => asset('images/banner-story.jpg'),
        'intro' => 'Nearly five decades of quality baking traditions, one milestone at a time.',
    ])

    <section class="container-marby py-14 sm:py-20">
        @if ($events->isEmpty())
            <p class="text-center text-marby-muted">Our timeline is coming soon.</p>
        @else
            <ol class="relative mx-auto max-w-5xl" role="list">
                {{-- vertical line: left on mobile, centered on desktop --}}
                <span class="absolute top-2 bottom-2 left-[1.15rem] w-0.5 bg-marby-line md:left-1/2 md:-translate-x-1/2" aria-hidden="true"></span>
                {{-- red fill that grows with scroll (full height without JS or with reduced motion) --}}
                <span data-scroll-fill class="absolute top-2 bottom-2 left-[1.15rem] w-0.5 origin-top bg-gradient-to-b from-marby-red to-marby-red-deep md:left-1/2 md:-translate-x-1/2" aria-hidden="true"></span>

                @foreach ($events as $i => $event)
                    @php($right = $i % 2 === 1)
                    <li data-reveal="{{ $right ? 'right' : 'left' }}" class="relative pb-12 pl-14 last:pb-0 md:grid md:grid-cols-2 md:gap-16 md:pl-0">
                        {{-- dot --}}
                        <span class="absolute top-1.5 left-2.5 flex size-5 items-center justify-center rounded-full bg-marby-paper ring-4 ring-marby-red md:left-1/2 md:-translate-x-1/2" aria-hidden="true">
                            <span class="size-2 rounded-full bg-marby-red"></span>
                        </span>

                        <div @class(['md:col-start-2' => $right, 'md:text-right' => ! $right])>
                            <p class="inline-block rounded-full bg-marby-red px-4 py-1 font-serif text-lg font-semibold text-white">{{ $event->year }}</p>
                            <div class="mt-3 overflow-hidden rounded-3xl bg-white text-left ring-1 ring-marby-line/50 transition hover:shadow-marby">
                                @if ($event->imageUrl())
                                    <img src="{{ $event->imageUrl() }}" alt="{{ $event->title }}" loading="lazy" decoding="async" class="aspect-[16/9] w-full object-cover">
                                @endif
                                <div class="p-5 sm:p-6">
                                    <h2 class="text-xl font-semibold sm:text-2xl">{{ $event->title }}</h2>
                                    @if ($event->description)
                                        <p class="mt-2 leading-relaxed text-marby-muted">{{ $event->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>
</x-layouts.app>
