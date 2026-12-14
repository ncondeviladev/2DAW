<x-layout>
    <x-slot:title>{{ $label->product }}</x-slot>

        <a href="{{ route('home') }}" class="text-ink/60 transition hover:text-brand">← Totes les etiquetes</a>

        <article class="mx-auto mt-10 max-w-2xl">
            <x-label-photo :label="$label" class="mb-8 max-w-sm" />
            <x-badge>{{ $label->category->name }}</x-badge>

            <h1 class="mt-6 font-serif text-5xl font-semibold tracking-tight text-ink sm:text-6xl">{{ $label->product }}
            </h1>

            @if ($label->variety)
                <p class="mt-2 text-2xl text-ink/60">{{ $label->variety }}</p>
            @endif

            <div class="mt-8 h-1 w-16 rounded-full bg-accent"></div>

            <p class="mt-8 text-xl leading-relaxed text-ink/80">{{ $label->description }}</p>
            <p class="mt-6 text-ink/60">{{ number_format($label->net_weight_g, 0, ',', '.') }} g · Envasat el
                {{ $label->packaged_at->format('d/m/Y') }}</p>
            <p class="mt-10 text-ink/60">{{ $label->user->name }} · {{ $label->created_at->format('d/m/Y') }}</p>
        </article>
</x-layout>