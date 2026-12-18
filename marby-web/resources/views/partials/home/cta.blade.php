{{-- Red band that sits on top of the footer --}}
<section class="container-marby">
    <div data-reveal class="relative grid items-center gap-8 overflow-hidden rounded-t-3xl bg-marby-red px-6 py-12 text-white sm:px-10 lg:grid-cols-2 lg:px-14">
        <svg class="anim-spin-slow pointer-events-none absolute -bottom-20 -left-10 size-72 text-white/10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 14.3l-4.8 2.6.9-5.4L4.2 7.7l5.4-.8z"/></svg>
        <div class="relative">
            <h2 class="text-3xl leading-tight font-bold !text-white sm:text-5xl">Bring the Taste of Marby to Your Table</h2>
            <p class="mt-3 text-white/85">Find Marby near you, ask about bulk orders, or just say hello.</p>
        </div>
        <div class="relative flex flex-wrap gap-3 lg:justify-end">
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-full bg-marby-dark px-8 py-3.5 text-sm font-bold tracking-wide text-white transition hover:bg-white hover:text-marby-red">Contact Us</a>
            @if ($fb = \App\Support\Settings::get('facebook_url'))
                <a href="{{ $fb }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-full border-2 border-white px-8 py-3 text-sm font-bold tracking-wide text-white transition hover:bg-white hover:text-marby-red">Message us on Facebook</a>
            @endif
        </div>
    </div>
</section>
