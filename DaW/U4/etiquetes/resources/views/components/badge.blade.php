@props(['tone' => 'brand'])

<span {{ $attributes->class([
    'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide',
    'bg-brand/10 text-brand' => $tone === 'brand',
    'bg-accent text-ink' => $tone === 'accent',
]) }}>
    {{ $slot }}
</span>