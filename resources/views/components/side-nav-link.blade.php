@props(['active'])

@php
    $classes = ($active ?? false)
    ? 'bg-[#01CBE1]'
    : 'hover:border-gray-500 transition duration-150 ease-in-out';

@endphp

<a {{ $attributes->class(['block py-2.5 px-4 rounded'])->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
