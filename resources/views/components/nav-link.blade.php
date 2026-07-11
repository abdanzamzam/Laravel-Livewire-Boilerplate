@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 text-sm font-medium text-primary-600 border-b-2 border-primary-600 transition-colors'
            : 'inline-flex items-center px-3 py-2 text-sm font-medium text-text-muted hover:text-text border-b-2 border-transparent hover:border-primary-300 transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
