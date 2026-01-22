@props(['as' => 'div'])

@php
    $tag = $as;
    $classes = 'card-surface';
@endphp

<{{ $tag }} {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</{{ $tag }}>
