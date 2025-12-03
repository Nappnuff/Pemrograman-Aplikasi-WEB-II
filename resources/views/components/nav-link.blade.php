{{-- resources/views/components/nav-link.blade.php --}}
@props(['active' => false])

@php
$classes = $active 
    ? 'block px-4 py-2 rounded bg-gray-700'
    : 'block px-4 py-2 rounded hover:bg-gray-700';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
