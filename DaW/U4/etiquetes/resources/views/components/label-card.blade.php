@props(['label'])

<article {{ $attributes->merge(['class' => 'flex h-full flex-col rounded-2xl border border-ink/10 bg-white p-6']) }}>
    <div class="flex-1">
        <x-label-photo :label="$label" class="mb-6" />
        <x-badge>{{ $label->category->name }}</x-badge>

        <h2 class="mt-4 font-serif text-3xl font-semibold tracking-tight text-ink">
            <a href="{{ route('labels.show', ['label' => $label->id]) }}"
                class="transition hover:text-brand">{{ $label->product }}</a>
        </h2>

        @if ($label->variety)
            <p class="text-lg text-ink/60">{{ $label->variety }}</p>
        @endif

        <p class="mt-4 leading-relaxed text-ink/70">{{ $label->description }}</p>
    </div>

    @isset($footer)
        <footer class="mt-6 border-t border-ink/10 pt-4 text-sm text-ink/60">
            {{ $footer }}
        </footer>
    @endisset
</article>