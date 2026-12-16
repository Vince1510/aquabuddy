@props(['active'])

@php
    $classes = ($active ?? false)
    ? 'bg-brand-cyan'
    : 'hover:border-gray-500';

@endphp

<a {{ $attributes->class(['block py-2.5 px-4 rounded'])->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
