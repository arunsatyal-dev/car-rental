@props([
    'label',
    'name',
    'type' => 'text',
    'as' => 'input',
    'help' => null,
])

@php
    $id = $attributes->get('id', $name);
    $value = $attributes->get('value', $slot);
    $attributes = $attributes->except('value');
    $error = $errors->first($name);
@endphp

<div class="space-y-1.5">
    <label for="{{ $id }}" class="text-sm font-semibold text-muted">{{ $label }}</label>

    @if ($as === 'textarea')
        <textarea
            name="{{ $name }}"
            id="{{ $id }}"
            {{ $attributes->merge([
                'class' => 'w-full rounded-xl border border-border bg-card/60 px-3 py-2.5 text-sm text-ink shadow-sm focus:border-forest focus:ring-2 focus:ring-forest/60 transition',
                'rows' => 4,
            ]) }}
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $id }}"
            value="{{ old($name, $value) }}"
            {{ $attributes->merge([
                'class' => 'w-full rounded-xl border border-border bg-card/60 px-3 py-2.5 text-sm text-ink shadow-sm focus:border-forest focus:ring-2 focus:ring-forest/60 transition',
            ]) }}
        >
    @endif

    @if ($help)
        <p class="text-xs text-muted">{{ $help }}</p>
    @endif

    @if ($error)
        <p class="text-xs text-red-600 font-medium">{{ $error }}</p>
    @endif
</div>
