@props(['href'])

<a {{ $attributes->merge(['href' => $href ?? '#']) }}
    class="block px-4 py-2 text-sm text-text-muted hover:bg-surface-secondary hover:text-text transition-colors">
    {{ $slot }}
</a>
