@props(['active' => false, 'href' => '#'])

@php
    $classes = $active
        ? 'bg-blue-700 text-white border-r-4 border-blue-400'
        : 'text-blue-200 hover:bg-blue-700 hover:text-white';
@endphp

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => "block px-4 py-3 text-sm font-medium transition-colors duration-200 {$classes}"]) }}>
    {{ $slot }}
</a>
