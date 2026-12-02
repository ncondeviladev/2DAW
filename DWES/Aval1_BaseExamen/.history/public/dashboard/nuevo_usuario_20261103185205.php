<!DOCTYPE html>
<html lang="ca" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechLeads - Nou usuari</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Capçalera del Panell -->
    <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-6 py-3.5">
            <div class="flex items-center gap-3">
                <a href="leads.php" class="flex items-center gap-2.5 group">
                    <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold shadow-md shadow-indigo-500/20 group-hover:scale-105 transition-transform">
                        TL
                    </div>
                    <span class="font-bold text-xl tracking-tight text-slate-900">Tech<span class="text-indigo-600">Leads</span></span>
                </a>
                <span class="hidden sm:inline-block text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                    Panell Comercial
                </span>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100/80 border border-slate-200 text-xs font-semibold text-slate-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Benvingut/da, <strong class="text-indigo-600">ana</strong></span>
                </div>

                <!-- Botó "Gestionar usuaris" (redissenyat) -->
                <a href="listado_usuarios.php" aria-current="page"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold text-white bg-indigo-600 border border-indigo-600 shadow-md shadow-indigo-500/20">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span>Usuaris</span>
                </a>

                <a href="logout.php" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold text-rose-600 hover:text-rose-700 bg-rose-50/60 hover:bg-rose-100/70 border border-rose-200/70 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Tancar sessió</span>
                </a>
            </div>
        </div>
    </header>

<main class="max-w-3xl mx-auto px-6 py-8 flex-1 w-full space-y-6">

    <a href="listado_usuarios.php"
       class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
        &larr; Tornar
    </a>

    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Nou usuari</h1>

    <!-- Errors de validació (mostrar només quan calga) -->
    <!--
    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
        <ul class="list-disc list-inside space-y-1">
            <li>Les contrasenyes no coincideixen.</li>
        </ul>
    </div>
    -->

    <form method="POST" action="nuevo_usuario.php"
          class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-6 space-y-5">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="nom_usuari" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nom d'usuari *</label>
                <input type="text" id="nom_usuari" name="nom_usuari" value="" required autocomplete="username"
                       class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
            </div>
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Correu electrònic *</label>
                <input type="email" id="email" name="email" value="" required autocomplete="email"
                       class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
            </div>
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Contrasenya *</label>
                <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"
                       class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
                <p class="text-xs text-slate-400 mt-1">Mínim 8 caràcters.</p>
            </div>
            <div>
                <label for="password_confirm" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Confirmar contrasenya *</label>
                <input type="password" id="password_confirm" name="password_confirm" required minlength="8" autocomplete="new-password"
                       class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
            </div>
        </div>

        <div>
            <label for="rol" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Rol *</label>
            <select id="rol" name="rol" required
                    class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
                <option value="" disabled selected>Selecciona un rol…</option>
                <option value="comercial">Comercial</option>
                <option value="administrador">Admin</option>
                <option value="gestor">Gestor</option>
            </select>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="listado_usuarios.php" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors">
                Cancel·lar
            </a>
            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-md shadow-indigo-500/20 transition-all">
                Crear usuari
            </button>
        </div>
    </form>

</main>

    <!-- Peu de pàgina -->
    <footer class="mt-auto border-t border-slate-200/80 bg-white py-6 text-sm text-slate-500">
        <div class="max-w-6xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
            <div class="flex items-center gap-2.5">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-600 text-xs font-bold text-white shadow-sm shadow-indigo-500/20">TL</span>
                <span class="font-bold text-slate-800">Tech<span class="text-indigo-600">Leads</span></span>
                <span class="text-xs text-slate-400">· Panell de Control Comercial</span>
            </div>
            <p class="text-xs text-slate-400">&copy; 2026 TechLeads · CFGS DAW</p>
        </div>
    </footer>

</body>

</html>
