<?php

require_once __DIR__ . '/../../config/bootstrap.php';

use App\Model\Usuari;

requereixLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Location: leads.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

}
try {
    $llistaUsuaris = $usuariDAO->findAll();


} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$titol = 'TechLeads - Panell d\'usuaris';
require_once __DIR__ . '/../../vistes/dashboard_capcalera.php';
?>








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

        <?php if ($_SESSION['rol'] === Usuari::ROL_ADMINISTRADOR): ?>
            <a href="nuevo_usuario.php"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-md shadow-indigo-500/20 transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Nou usuari</span>
            </a>
        <?php endif ?>
    </div>

    <!-- Missatge d'èxit / error (mostrar només quan calga) -->

    <?php if (!empty($_SESSION['msg_exit'])): ?>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">
            <?= e($_SESSION['msg_exit']) ?>
        </div>
        <?php unset($_SESSION['msg_exit']); ?>
    <?php endif ?>
    <?php if (!empty($_SESSION['msg_error'])): ?>
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
            <?= e($_SESSION['msg_error']) ?>
        </div>
        <?php unset($_SESSION['msg_error']); ?>
    <?php endif; ?>


    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-700">
                            Usuari</th>
                        <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-700">
                            Correu electrònic</th>
                        <th scope="col" class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-700">
                            Rol</th>
                        <th scope="col"
                            class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-700 text-right">
                            <span class="sr-only">Accions</span>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    <!-- ===== Fila d'usuari (repetir amb foreach) ===== -->
                    <?php foreach ($llistaUsuaris as $u): ?>
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold uppercase">A</span>
                                    <span class="font-semibold text-slate-900">
                                        <?= e($u->getUsuari()) ?>

                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600"><?= e($u->getEmail()) ?></td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <?= e($u->getRol()) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <?php if (!empty($_SESSION['rol']) && $_SESSION['rol'] === Usuari::ROL_ADMINISTRADOR && $u->getId() !== $_SESSION['usuari_id']): ?>

                                    <form method="POST" action="eliminar_usuari.php"
                                        onsubmit="return confirm('Segur que vols eliminar aquest usuari?');">
                                        <input type="hidden" name="usuari_id" value="<?= e($u->getId()) ?>">
                                        <button type="submit" title="Eliminar usuari" aria-label="Eliminar l'usuari ana"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <!-- ===== Fi fila ===== -->



                </tbody>
            </table>
        </div>

        <!-- Estat buit (mostrar en lloc de la taula si no hi ha usuaris) -->
        <!--
        <p class="px-5 py-10 text-center text-sm text-slate-500">Encara no hi ha cap usuari.</p>
        -->
    </div>
</main>

<?php require_once __DIR__ . '/../../vistes/dashboard_peu.php';