<x-layout>
    <x-slot:title>Etiquetes publicades</x-slot>

        <h1 class="font-serif text-5xl font-semibold tracking-tight text-ink sm:text-6xl">Etiquetes</h1>
        <div class="mt-6 h-1 w-16 rounded-full bg-accent"></div>
        <p class="mt-6 max-w-xl text-xl leading-relaxed text-ink/70">Les últimes etiquetes publicades.</p>

        <x-button :href="route('register')" class="mt-8">Crea la teua etiqueta</x-button>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($labels as $label)
                <x-label-card :label="$label" class="transition hover:border-brand">
                    <x-slot:footer>
                        {{ $label->user->name }} · {{ $label->created_at->format('d/m/Y') }}
                        </x-slot>
                </x-label-card>
            @empty
                <p class="text-lg text-ink/60">Encara no hi ha cap etiqueta publicada.</p>
            @endforelse
        </div>
        <div class="mt-12">
            {{ $labels->links() }}
        </div>
</x-layout>