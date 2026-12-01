@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-4 py-2 bg-gray-100 text-gray-900 text-sm font-semibold rounded-full transition duration-200 ease-in-out'
            : 'inline-flex items-center px-4 py-2 text-gray-500 hover:text-gray-900 hover:bg-gray-50 text-sm font-medium rounded-full transition duration-200 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

