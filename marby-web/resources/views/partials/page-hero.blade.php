{{-- Inner page banner: dark photo, white title, breadcrumb. Vars: $eyebrow, $heading, $intro (optional), $crumbs (optional [[label, url], ...]) --}}
<section class="relative isolate overflow-hidden bg-marby-dark">
    <img src="{{ $bannerImage ?? asset('images/og-image.jpg') }}" alt="" class="absolute inset-0 -z-10 size-full object-cover" fetchpriority="high">
    <div class="absolute inset-0 -z-10 bg-black/70" aria-hidden="true"></div>

    <div class="container-marby py-20 text-center sm:py-28">
        <p class="eyebrow anim-in">{{ $eyebrow }}</p>
        <h1 style="--d:120ms" class="anim-in mt-3 text-4xl font-bold !text-white sm:text-6xl">{{ $heading }}</h1>
        @isset($intro)
            <p style="--d:240ms" class="anim-in mx-auto mt-4 max-w-2xl text-white/80">{{ $intro }}</p>
        @endisset
        <nav aria-label="Breadcrumb" style="--d:320ms" class="anim-in mt-6 text-sm">
            <ol class="inline-flex flex-wrap items-center justify-center gap-2 text-white/70" role="list">
                <li><a href="{{ route('home') }}" class="hover:text-marby-red">Home</a></li>
                @foreach ($crumbs ?? [] as [$label, $url])
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ $url }}" class="hover:text-marby-red">{{ $label }}</a></li>
                @endforeach
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-semibold text-marby-red">{{ $current ?? $heading }}</li>
            </ol>
        </nav>
    </div>
</section>
