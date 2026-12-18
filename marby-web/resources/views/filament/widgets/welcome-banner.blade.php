<x-filament-widgets::widget>
    <div class="relative isolate overflow-hidden rounded-2xl bg-[#e11f26] px-6 py-8 text-white shadow-[0_24px_48px_-24px_rgb(225_31_38/0.8)] sm:px-10 sm:py-10">
        {{-- Decorative bread shape --}}
        <svg class="marby-welcome-art pointer-events-none absolute -right-8 -bottom-14 -z-10 size-56 text-white/10 sm:right-8 sm:size-64" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 10c0-3.3 3.6-6 8-6s8 2.7 8 6c0 1.1-.9 2-2 2v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7c-1.1 0-2-.9-2-2z"/></svg>

        <p class="text-xs font-bold tracking-[0.2em] text-white/75 uppercase">// Marby Admin</p>
        <h2 class="marby-serif mt-2 text-3xl leading-tight sm:text-4xl">Welcome back, {{ $name }}!</h2>
        <p class="mt-2 max-w-xl text-white/85">
            @if ($unread > 0)
                You have {{ $unread }} unread {{ Str::plural('inquiry', $unread) }} waiting for a reply.
            @else
                All inquiries are read. Here is a quick way to keep the website fresh.
            @endif
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ $links['newProduct'] }}" wire:navigate
               class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-bold text-[#e11f26] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#231f20] hover:text-white">
                <x-filament::icon icon="heroicon-m-plus" class="size-4" />
                New product
            </a>
            <a href="{{ $links['inquiries'] }}" wire:navigate
               class="inline-flex items-center gap-2 rounded-full border-2 border-white/70 px-5 py-2 text-sm font-bold transition hover:-translate-y-0.5 hover:border-white hover:bg-white hover:text-[#e11f26]">
                <x-filament::icon icon="heroicon-m-inbox" class="size-4" />
                Inquiries
                @if ($unread > 0)
                    <span class="rounded-full bg-[#231f20] px-2 py-0.5 text-xs text-white">{{ $unread }}</span>
                @endif
            </a>
            <a href="{{ $links['settings'] }}" wire:navigate
               class="inline-flex items-center gap-2 rounded-full border-2 border-white/70 px-5 py-2 text-sm font-bold transition hover:-translate-y-0.5 hover:border-white hover:bg-white hover:text-[#e11f26]">
                <x-filament::icon icon="heroicon-m-cog-6-tooth" class="size-4" />
                Website settings
            </a>
            <a href="{{ $links['website'] }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-bold text-white/90 underline-offset-4 transition hover:text-white hover:underline">
                View website
                <x-filament::icon icon="heroicon-m-arrow-top-right-on-square" class="size-4" />
            </a>
        </div>
    </div>
</x-filament-widgets::widget>
