

?php

require_once __DIR__ . '/../../config/bootstrap.php';

use App\Model\Nota;

requereixLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST')





<!DOCTYPE html>
<html lang="ca" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechLeads - Usuaris</title>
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

<main class="max-w-5xl mx-auto px-6 py-8 flex-1 w-full space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="leads.php"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
                &larr; Tornar als leads
            </a>
            <h1 class="mt-2 text-2xl font-extrabold text-slate-900 tracking-tight">Usuaris</h1>
            <p class="text-sm text-slate-500">Gestiona qui té accés al panell comercial.</p>
        </div>

        <a href="nuevo_usuario.php"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-md shadow-indigo-500/20 transition-all">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Nou usuari</span>
        </a>
    </div>

    <!-- Missatge d'èxit / error (mostrar només quan calga) -->
    <!--
    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">
        Usuari creat correctament.
    </div>
    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
        No s'ha pogut eliminar l'usuari.
    </div>
    -->

    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-700">Usuari</th>
                        <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-700">Correu electrònic</th>
                        <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-700">Rol</th>
                        <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-700 text-right">
                            <span class="sr-only">Accions</span>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    <!-- ===== Fila d'usuari (repetir amb foreach) ===== -->
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold uppercase">A</span>
                                <span class="font-semibold text-slate-900">ana</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">ana@techleads.exemple</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Comercial</span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="eliminar_usuari.php"
                                  onsubmit="return confirm('Segur que vols eliminar aquest usuari?');">
                                <input type="hidden" name="usuari_id" value="1">
                                <button type="submit" title="Eliminar usuari" aria-label="Eliminar l'usuari ana"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <!-- ===== Fi fila ===== -->

                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold uppercase">M</span>
                                <span class="font-semibold text-slate-900">marc</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">marc@techleads.exemple</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Administrador</span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="eliminar_usuari.php"
                                  onsubmit="return confirm('Segur que vols eliminar aquest usuari?');">
                                <input type="hidden" name="usuari_id" value="2">
                                <button type="submit" title="Eliminar usuari" aria-label="Eliminar l'usuari marc"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold uppercase">L</span>
                                <span class="font-semibold text-slate-900">laia</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">laia@techleads.exemple</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Gestor</span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="eliminar_usuari.php"
                                  onsubmit="return confirm('Segur que vols eliminar aquest usuari?');">
                                <input type="hidden" name="usuari_id" value="3">
                                <button type="submit" title="Eliminar usuari" aria-label="Eliminar l'usuari laia"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- Estat buit (mostrar en lloc de la taula si no hi ha usuaris) -->
        <!--
        <p class="px-5 py-10 text-center text-sm text-slate-500">Encara no hi ha cap usuari.</p>
        -->
    </div>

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
