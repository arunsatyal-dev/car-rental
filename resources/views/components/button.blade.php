@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full font-semibold transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-forest shadow-sm';
    $variants = [
        'primary' => 'bg-coffee text-card hover:-translate-y-0.5 hover:shadow-md focus-visible:ring-forest focus-visible:ring-offset-cream',
        'secondary' => 'bg-forest text-card hover:-translate-y-0.5 hover:shadow-md focus-visible:ring-coffee focus-visible:ring-offset-cream',
        'ghost' => 'border border-border bg-card/70 text-ink hover:border-coffee hover:text-coffee',
        'muted' => 'bg-muted/10 text-muted hover:text-ink',
    ];
    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
