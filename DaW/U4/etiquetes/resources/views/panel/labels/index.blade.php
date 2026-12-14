<x-layout>
    <x-slot:title>Les meues etiquetes</x-slot>

        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <h1 class="font-serif text-5xl font-semibold tracking-tight text-ink">Les meues etiquetes</h1>
                <div class="mt-6 h-1 w-16 rounded-full bg-accent"></div>
            </div>

            <x-button href="#">Nova etiqueta</x-button>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($labels as $label)
                <x-label-card :label="$label">
                    <x-slot:footer>
                        <div class="flex gap-6 font-semibold">
                            <a href="{{ route('labels.show', ['label' => $label]) }}"
                                class="text-brand hover:underline">Veure</a>
                            <a href="#" class="text-brand hover:underline">Editar</a>
                        </div>
                        </x-slot>
                </x-label-card>
            @empty
                <p class="text-lg text-ink/60">Encara no has creat cap etiqueta.</p>
            @endforelse
        </div>
</x-layout>