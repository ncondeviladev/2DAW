<x-layout>
    <x-slot:title>Pàgina no trobada</x-slot>

    <div class="mx-auto max-w-xl py-12 text-center">
        <p class="font-serif text-8xl font-semibold tracking-tight text-brand">404</p>
        <div class="mx-auto mt-8 h-1 w-16 rounded-full bg-accent"></div>

        <h1 class="mt-8 font-serif text-4xl font-semibold tracking-tight text-ink">Esta pàgina no existix</h1>
        <p class="mt-4 text-xl leading-relaxed text-ink/70">Pot ser que l'etiqueta s'haja eliminat o que l'enllaç no siga correcte.</p>

        <x-button :href="route('home')" class="mt-10">Torna a la portada</x-button>
    </div>
</x-layout>