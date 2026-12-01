@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 bg-indigo-50 text-indigo-700 text-sm font-semibold rounded-lg transition duration-200 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 text-gray-500 hover:text-gray-900 hover:bg-gray-50 text-sm font-medium rounded-lg transition duration-200 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

