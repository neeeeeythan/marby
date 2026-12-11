<section class="bg-marby-paper">
    <div data-reveal="zoom" class="container-marby py-16 text-center sm:py-20">
        <h2 class="mx-auto max-w-2xl text-3xl font-semibold sm:text-4xl">Bring the taste of Marby to your table.</h2>
        <p class="mx-auto mt-4 max-w-xl text-marby-muted">Find Marby products near you, ask about bulk orders, or get in touch to learn more about our baked goods.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('contact') }}" class="btn-marby">Get in Touch</a>
            @if ($fb = \App\Support\Settings::get('facebook_url'))
                <a href="{{ $fb }}" target="_blank" rel="noopener" class="btn-marby-outline">Message us on Facebook</a>
            @endif
        </div>
    </div>
</section>
