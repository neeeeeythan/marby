@props([
    'name',
    'label',
    'type' => 'text',
    'required' => false,
    'textarea' => false,
    'autocomplete' => null,
    'hint' => null,
])
@php
    $id = 'field-'.$name;
    $hasError = $errors->has($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->implode(' ');
    $classes = 'mt-1.5 block w-full rounded-2xl border bg-white px-4 py-3 text-marby-ink placeholder:text-marby-muted/60 transition focus:outline-none focus:ring-4 '
        .($hasError
            ? 'border-marby-red focus:border-marby-red focus:ring-marby-red/15'
            : 'border-marby-gold-soft focus:border-marby-red focus:ring-marby-red/15');
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="text-sm font-bold text-marby-cocoa">
        {{ $label }}
        @if ($required)
            <span class="text-marby-red" aria-hidden="true">*</span>
        @else
            <span class="font-normal text-marby-muted">(optional)</span>
        @endif
    </label>

    @if ($textarea)
        <textarea id="{{ $id }}" name="{{ $name }}" rows="6"
                  @if ($required) required @endif
                  @if ($hasError) aria-invalid="true" @endif
                  @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                  {{ $attributes->except('class')->merge(['class' => $classes.' resize-y']) }}>{{ old($name) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}"
               @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               @if ($required) required @endif
               @if ($hasError) aria-invalid="true" @endif
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               {{ $attributes->except('class')->merge(['class' => $classes]) }}>
    @endif

    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-xs text-marby-muted">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm font-semibold text-marby-red">{{ $message }}</p>
    @enderror
</div>
