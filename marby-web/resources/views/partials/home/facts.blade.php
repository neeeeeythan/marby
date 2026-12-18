@php
    $facts = [
        ['label' => 'Established', 'value' => 1976, 'icon' => 'M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 14.3l-4.8 2.6.9-5.4L4.2 7.7l5.4-.8z'],
        ['label' => 'Years of Baking', 'value' => now()->year - 1976, 'icon' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 10.4V6h-2v7.6l5.2 3.1 1-1.7z'],
        ['label' => 'Product Lines', 'value' => $categories->count(), 'icon' => 'M4 10c0-3.3 3.6-6 8-6s8 2.7 8 6c0 1.1-.9 2-2 2v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7c-1.1 0-2-.9-2-2z'],
        ['label' => 'Marby Products', 'value' => $categories->sum(fn ($c) => $c->activeProducts->count()), 'icon' => 'M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM1 2v2h2l3.6 7.6-1.4 2.4c-.6 1.3.4 3 1.8 3h12v-2H7.4l1.1-2h7.5c.8 0 1.4-.4 1.8-1l3.6-6.5c.4-.7-.1-1.5-.9-1.5H5.2L4.3 2z'],
    ];
@endphp
<section class="container-marby pt-16 sm:pt-24">
    <div data-reveal-stagger="120" class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
        @foreach ($facts as $fact)
            <div class="group rounded-2xl bg-marby-light px-4 py-8 text-center transition duration-300 hover:-translate-y-1 hover:bg-marby-red sm:p-10">
                <svg fill-rule="evenodd" class="anim-wiggle mx-auto size-12 text-marby-red transition group-hover:text-white sm:size-14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $fact['icon'] }}"/></svg>
                <p class="mt-5 text-sm text-marby-muted transition group-hover:text-white/85">{{ $fact['label'] }}</p>
                <p class="mt-1 font-serif text-4xl font-bold text-marby-dark transition group-hover:text-white sm:text-5xl" data-count-up>{{ $fact['value'] }}</p>
            </div>
        @endforeach
    </div>
</section>
