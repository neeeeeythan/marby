{{-- Simple page heading band. Vars: $eyebrow, $heading, $intro (optional) --}}
<section class="bg-marby-cream">
    <div class="container-marby py-14 text-center sm:py-20">
        <p class="eyebrow anim-in">{{ $eyebrow }}</p>
        <h1 style="--d:120ms" class="anim-in mt-3 text-4xl font-semibold sm:text-5xl">{{ $heading }}</h1>
        @isset($intro)
            <p style="--d:240ms" class="anim-in mx-auto mt-4 max-w-2xl text-marby-muted">{{ $intro }}</p>
        @endisset
    </div>
</section>
