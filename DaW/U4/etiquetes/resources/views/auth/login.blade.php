<x-layout>
    <x-slot:title>Accedeix</x-slot>

    <div class="mx-auto max-w-md">
        <h1 class="font-serif text-4xl font-semibold tracking-tight text-ink">Accedeix</h1>
        <p class="mt-3 text-lg text-ink/70">Entra per a crear i gestionar les teues etiquetes.</p>

        <form method="POST" action="#" class="mt-10 space-y-6">
            <x-input label="Correu electrònic" name="email" type="email" autocomplete="email" />
            <x-input label="Contrasenya" name="password" type="password" autocomplete="current-password" />

            <x-button type="submit" class="w-full  mt-4">Entra</x-button>
        </form>

        <p class="mt-8 text-ink/70">
            Encara no tens compte?
            <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">Registra't</a>
        </p>
    </div>
</x-layout>