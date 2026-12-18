<x-layouts.app page="about" :breadcrumbs="[['name' => 'About Us', 'url' => route('about')]]">
    @include('partials.page-hero', [
        'eyebrow' => 'About Us',
        'heading' => 'Baking Quality Since 1976',
        'current' => 'About Us',
        'bannerImage' => asset('images/banner-about.jpg'),
        'intro' => 'The story, people and traditions behind every Marby product.',
    ])

    <section class="container-marby py-14 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div data-reveal class="prose-marby text-base leading-relaxed sm:text-lg lg:col-span-7">
                @if (filled($content))
                    {!! $content !!}
                @else
                    <p class="text-marby-muted">Our story is coming soon.</p>
                @endif
            </div>

            <aside data-reveal="right" style="--reveal-delay:150ms" class="lg:col-span-5">
                <div class="lg:sticky lg:top-28">
                    <div class="relative">
                        <img src="{{ $image }}" alt="Marby baked goods" loading="lazy" decoding="async"
                             class="aspect-[4/5] w-full rounded-[1.75rem] object-cover shadow-marby">
                        <div class="anim-float absolute -bottom-5 left-6 flex flex-col items-center rounded-2xl bg-marby-red px-6 py-4 text-white shadow-xl">
                            <span class="font-serif text-3xl font-bold">1976</span>
                            <span class="text-xs font-bold tracking-wider uppercase">Established</span>
                        </div>
                    </div>
                    <div class="mt-12 rounded-3xl bg-marby-light p-6 ring-1 ring-marby-line/50">
                        <h2 class="text-xl font-semibold">See how we grew</h2>
                        <p class="mt-2 text-sm text-marby-muted">Follow the milestones that shaped Marby, from our first bakery to today.</p>
                        <a href="{{ route('timeline') }}" class="btn-marby mt-5">View our timeline</a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
