{{-- FAQ chat box (Phase 4). Automated answers only: no live chat, no AI. --}}
<div x-data="faqChat" @keydown.escape.window="open && close()" class="print:hidden">
    <script type="application/json" id="faq-chat-data">@json($chatData)</script>

    {{-- Teaser bubble --}}
    <div x-show="teaser && ! open" x-cloak
         x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0"
         class="fixed right-4 bottom-22 z-40 flex max-w-60 items-start gap-2 rounded-2xl rounded-br-sm bg-white py-3 pr-2 pl-4 text-sm shadow-marby ring-1 ring-marby-gold-soft/60 sm:right-6 sm:bottom-24">
        <button type="button" @click="show()" class="text-left font-semibold text-marby-cocoa">
            Hi! Have a question? We're happy to help.
        </button>
        <button type="button" @click="dismissTeaser()" class="-mt-1 inline-flex size-7 shrink-0 items-center justify-center rounded-full text-marby-muted hover:bg-marby-cream" aria-label="Dismiss">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    {{-- Launcher --}}
    <button type="button" x-ref="launcher" @click="toggle()"
            :class="messages.length ? '' : 'anim-pulse-ring'"
            class="fixed right-4 bottom-4 z-40 inline-flex size-14 items-center justify-center rounded-full bg-marby-red text-white shadow-marby transition hover:scale-105 hover:bg-marby-red-deep focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-marby-red motion-reduce:transition-none sm:right-6 sm:bottom-6"
            :aria-expanded="open.toString()" aria-controls="faq-chat-panel"
            :aria-label="open ? 'Close help chat' : 'Open help chat'">
        <svg x-show="! open" class="size-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6l2.6-2.6A2 2 0 018 17h10a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v14z"/></svg>
        <svg x-show="open" x-cloak class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>

    {{-- Panel --}}
    <section id="faq-chat-panel" x-ref="panel" x-show="open" x-cloak tabindex="-1"
             x-transition:enter="transition duration-250 ease-out" x-transition:enter-start="translate-y-4 opacity-0 sm:scale-95" x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
             x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="translate-y-4 opacity-0"
             role="dialog" aria-modal="false" aria-labelledby="faq-chat-title"
             class="fixed inset-x-3 bottom-22 z-40 flex max-h-[min(36rem,calc(100dvh-7rem))] origin-bottom-right flex-col overflow-hidden rounded-3xl bg-marby-paper shadow-2xl ring-1 ring-marby-gold-soft/60 outline-none sm:inset-x-auto sm:right-6 sm:bottom-24 sm:w-96">

        {{-- Header --}}
        <header class="flex items-center gap-3 bg-marby-red px-4 py-3 text-white">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-white p-1">
                <img src="{{ asset('images/logo.png') }}" alt="" class="w-full">
            </span>
            <div class="min-w-0 flex-1">
                <h2 id="faq-chat-title" class="font-serif text-lg leading-tight font-semibold !text-white">Marby Help</h2>
                <p class="text-xs text-white/80">Quick answers to common questions</p>
            </div>
            <button type="button" x-show="messages.length > 1" @click="restart()" class="inline-flex size-9 items-center justify-center rounded-full hover:bg-white/15" aria-label="Start over" title="Start over">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.6 15A7 7 0 0018.4 15M18.4 9A7 7 0 005.6 9"/></svg>
            </button>
            <button type="button" @click="close()" class="-mr-1 inline-flex size-9 items-center justify-center rounded-full hover:bg-white/15" aria-label="Close help chat">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </header>

        {{-- Conversation --}}
        <div x-ref="log" role="log" aria-live="polite" aria-relevant="additions" class="relative min-h-0 flex-1 space-y-3 overflow-y-auto overscroll-contain px-4 py-4">
            <template x-for="m in messages" :key="m.id">
                <div class="flex" :data-from="m.from" :class="m.from === 'user' ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[85%]">
                        <span class="sr-only" x-text="m.from === 'user' ? 'You:' : 'Marby:'"></span>
                        <p class="rounded-2xl px-4 py-2.5 text-sm leading-relaxed whitespace-pre-line"
                           :class="m.from === 'user'
                               ? 'rounded-br-sm bg-marby-red text-white'
                               : 'rounded-bl-sm bg-white text-marby-ink ring-1 ring-marby-gold-soft/50'"
                           x-text="m.text"></p>
                        <template x-if="m.link">
                            <a :href="m.link.url"
                               :target="m.link.external ? '_blank' : null"
                               :rel="m.link.external ? 'noopener' : null"
                               class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-marby-red px-4 py-2 text-xs font-bold text-white transition hover:bg-marby-red-deep">
                                <span x-text="m.link.label"></span>
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                                <span x-show="m.link.external" class="sr-only">(opens in a new tab)</span>
                            </a>
                        </template>
                    </div>
                </div>
            </template>

            {{-- Typing indicator --}}
            <div x-show="typing" class="flex justify-start" aria-hidden="true">
                <div class="flex items-center gap-1 rounded-2xl rounded-bl-sm bg-white px-4 py-3.5 ring-1 ring-marby-gold-soft/50">
                    <span class="size-2 animate-bounce rounded-full bg-marby-muted/70 motion-reduce:animate-none"></span>
                    <span class="size-2 animate-bounce rounded-full bg-marby-muted/70 [animation-delay:150ms] motion-reduce:animate-none"></span>
                    <span class="size-2 animate-bounce rounded-full bg-marby-muted/70 [animation-delay:300ms] motion-reduce:animate-none"></span>
                </div>
            </div>
            <p x-show="typing" class="sr-only">Marby is typing</p>
        </div>

        {{-- Quick replies --}}
        <div x-show="idle" class="shrink-0 border-t border-marby-gold-soft/50 bg-white">
            <div x-show="faqs.length" class="max-h-36 overflow-y-auto px-4 pt-3 pb-2 sm:max-h-44">
                <p class="mb-2 text-xs font-semibold text-marby-muted">Choose a question:</p>
                <div class="flex flex-wrap gap-2">
                    <template x-for="faq in faqs" :key="faq.id">
                        <button type="button" @click="ask(faq)"
                                class="rounded-full border border-marby-red/40 px-3 py-1.5 text-left text-xs font-semibold text-marby-red transition hover:bg-marby-red hover:text-white"
                                x-text="faq.question"></button>
                    </template>
                </div>
            </div>
            <p class="border-t border-marby-gold-soft/30 px-4 py-2.5 text-xs text-marby-muted">
                Other concerns?
                <a href="{{ route('contact') }}" class="font-bold text-marby-red underline underline-offset-2 hover:text-marby-red-deep">Contact us</a>
            </p>
        </div>
    </section>
</div>
