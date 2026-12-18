<x-layouts.app page="contact" :breadcrumbs="[['name' => 'Contact', 'url' => route('contact')]]">
    @include('partials.page-hero', [
        'eyebrow' => 'Contact',
        'heading' => 'Get in Touch',
        'current' => 'Contact',
        'bannerImage' => asset('images/banner-contact.jpg'),
        'intro' => 'Questions about our products, distribution or bulk orders? Send us a message and our team will get back to you.',
    ])

    <section class="container-marby py-14 sm:py-20">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
            {{-- Details --}}
            <aside data-reveal="left" class="space-y-6 lg:col-span-5">
                <div class="rounded-3xl bg-marby-light p-6 ring-1 ring-marby-line/50 sm:p-8">
                    <h2 class="text-2xl font-semibold">Contact details</h2>
                    <ul class="mt-6 space-y-5" role="list">
                        @if ($settings['contact_phone'])
                            <li class="flex gap-4">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-marby-red text-white" aria-hidden="true">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.49a1 1 0 01-.5 1.21l-2.26 1.13a11.04 11.04 0 005.52 5.52l1.13-2.26a1 1 0 011.21-.5l4.49 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-marby-dark">Phone</p>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['contact_phone']) }}" class="text-marby-ink hover:text-marby-red">{{ $settings['contact_phone'] }}</a>
                                </div>
                            </li>
                        @endif
                        @if ($settings['contact_email'])
                            <li class="flex gap-4">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-marby-red text-white" aria-hidden="true">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-marby-dark">Email</p>
                                    <a href="mailto:{{ $settings['contact_email'] }}" class="break-all text-marby-ink hover:text-marby-red">{{ $settings['contact_email'] }}</a>
                                </div>
                            </li>
                        @endif
                        @if ($settings['contact_address'])
                            <li class="flex gap-4">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-marby-red text-white" aria-hidden="true">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.66 16.66L13.41 20.9a2 2 0 01-2.83 0l-4.24-4.24a8 8 0 1111.32 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-marby-dark">Address</p>
                                    <p class="whitespace-pre-line">{{ $settings['contact_address'] }}</p>
                                </div>
                            </li>
                        @endif
                    </ul>

                    @if ($settings['facebook_url'] || $settings['instagram_url'])
                        <div class="mt-8 border-t border-marby-line/60 pt-6">
                            <p class="text-sm font-bold text-marby-dark">Follow us</p>
                            <div class="mt-3 flex flex-wrap gap-3">
                                @if ($settings['facebook_url'])
                                    <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener" class="btn-marby-outline !py-2">Facebook</a>
                                @endif
                                @if ($settings['instagram_url'])
                                    <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener" class="btn-marby-outline !py-2">Instagram</a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                @if ($mapSrc)
                    <div class="overflow-hidden rounded-3xl ring-1 ring-marby-line/50">
                        <iframe src="{{ $mapSrc }}" title="Map showing the Marby location" class="aspect-video w-full border-0 lg:aspect-[4/3]"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                @endif
            </aside>

            {{-- Form --}}
            <div data-reveal="right" style="--reveal-delay:120ms" class="lg:col-span-7">
                <div id="contact-form" class="scroll-mt-28 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-marby-line/50 sm:p-10">
                    <h2 class="text-2xl font-semibold sm:text-3xl">Send us a message</h2>
                    <p class="mt-2 text-sm text-marby-muted">Fields marked <span class="text-marby-red">*</span> are required.</p>

                    @if (session('status'))
                        <div class="mt-6 flex gap-3 rounded-2xl bg-green-50 p-4 text-green-800 ring-1 ring-green-200" role="status">
                            <svg class="mt-0.5 size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <p class="font-semibold">{{ session('status') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-2xl bg-red-50 p-4 text-marby-red-deep ring-1 ring-red-200" role="alert">
                            <p class="font-semibold">{{ $errors->first('form') ?: 'Please check the highlighted fields and try again.' }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2" novalidate>
                        @csrf

                        <x-form.field name="name" label="Full name" required autocomplete="name" />
                        <x-form.field name="email" label="Email address" type="email" required autocomplete="email" />
                        <x-form.field name="phone" label="Phone number" type="tel" autocomplete="tel" />
                        <x-form.field name="subject" label="Subject" required />
                        <x-form.field name="message" label="Message" textarea required class="sm:col-span-2" />

                        {{-- Honeypot: hidden from people and screen readers, bots tend to fill it. --}}
                        <div class="absolute -left-[9999px] size-px overflow-hidden" aria-hidden="true">
                            <label for="field-website">Leave this field empty</label>
                            <input id="field-website" type="text" name="website" tabindex="-1" autocomplete="off" value="">
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit" class="btn-marby w-full sm:w-auto">
                                Send message
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
