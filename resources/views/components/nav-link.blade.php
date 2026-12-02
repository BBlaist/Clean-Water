@props(['active' => false])

<a {{ $attributes->class([
    'px-3 py-2 font-bold transition-colors hover:text-blue-800',
    'text-blue-400' => $active,
    'text-blue-800'   => ! $active,
]) }}>
    {{ $slot }}
</a>
