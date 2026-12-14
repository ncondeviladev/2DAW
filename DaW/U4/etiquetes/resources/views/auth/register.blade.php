<x-layout>
    <x-slot:title>Registra't</x-slot>

    <div class="mx-auto max-w-md">
        <h1 class="font-serif text-4xl font-semibold tracking-tight text-ink">Crea el teu compte</h1>
        <p class="mt-3 text-lg text-ink/70">Registra't per a començar a crear etiquetes.</p>

        <form method="POST" action="#" class="mt-10 space-y-6">
            <x-input label="Nom" name="name" autocomplete="name" />
            <x-input label="Correu electrònic" name="email" type="email" autocomplete="email" />
            <x-input label="Contrasenya" name="password" type="password" autocomplete="new-password" />
            <x-input label="Repetix la contrasenya" name="password_confirmation" type="password" autocomplete="new-password" />

            <x-button type="submit" class="w-full  mt-4">Crea el compte</x-button>
        </form>

        <p class="mt-8 text-ink/70">
            Ja tens compte?
            <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Accedeix</a>
        </p>
    </div>
</x-layout>