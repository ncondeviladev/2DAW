<?php

require_once __DIR__ . '/../../config/bootstrap.php';

use App\Model\Usuari;

requereixLogin();

if (($_SESSION['rol'] ?? '') !== Usuari::ROL_ADMINISTRADOR) {
    header('Location: listado_usuarios.php');
    exit;
}

$errors = [];
$nomUsuari = trim($_POST['nom_usuari'] ?? '');
$email = trim($_POST['email'] ?? '');
$rol = trim($_POST['rol'] ?? '');
$contrasenya = trim($_POST['password'] ?? '');
$contrasenya2 = trim($_POST['password_confirm'] ?? '');

$rolsPermesos = [Usuari::ROL_COMERCIAL, Usuari::ROL_GESTOR, Usuari::ROL_ADMINISTRADOR];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {



    if (strlen($nomUsuari) < 5) {
        $errors['nom_usuari'] = 'El nombre de usuario debe tener al menos 5 caracteres.';
    } else if ($usuariDAO->findByUsuari($nomUsuari) !== null) {
        $errors['nom_usuari'] = 'El nombre de usuario ya existe.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'El email no es vàlid';
    } else if ($usuariDAO->findByEmail($email) !== null) {
        $errors['email'] = 'El email ja existeix';
    }
    if (strlen($contrasenya) < 6) {
        $errors['password'] = 'La contraseña debe tener al menos 8 caracteres.';
    }
    if ($contrasenya !== $contrasenya2) {
        $errors['password_confirm'] = 'Las contraseñas no coinciden.';
    }
    if ($rol === '') {
        $errors['rol'] = 'El rol es obligatorio.';
    } else if (!in_array($rol, $rolsPermesos, true)) {
        $errors['rol'] = 'El rol seleccionat no és vàlid.';
    }

    if (empty($errors)) {
        $hash = password_hash($contrasenya, PASSWORD_DEFAULT);
        $nouUsuari = new Usuari(
            usuari: $nomUsuari,
            contrasenya: $hash,
            email: $email,
            rol: $rol,
        );

        try {
            $usuariDAO->insert($nouUsuari);
            $_SESSION['msg_exit'] = 'Usuari creat correctament.';
            header('Location: listado_usuarios.php');
            exit;
        } catch (\PDOException $e) {
            $errors['bd'] = "Error al crear l'usuari.";
        }
    }


}

$titol = 'TechLeads - Nou Usuari.';
require_once __DIR__ . '/../../vistes/dashboard_capcalera.php';
?>



<main class="max-w-3xl mx-auto px-6 py-8 flex-1 w-full space-y-6">

    <a href="listado_usuarios.php"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
        &larr; Tornar
    </a>

    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Nou usuari</h1>

    <!-- Errors de validació (mostrar només quan calga) -->
    <?php if (!empty($errors)): ?>
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
            <ul class="list-disc list-inside space-y-1">
                <?php foreach ($errors as $e): ?>
                    <li><?= e($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>


    <form method="POST" action="nuevo_usuario.php"
        class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-6 space-y-5">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="nom_usuari"
                    class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nom d'usuari
                    *</label>
                <input type="text" id="nom_usuari" name="nom_usuari" value="<?= e($nomUsuari) ?>" required
                    autocomplete="username"
                    class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
            </div>
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Correu
                    electrònic
                    *</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required autocomplete="email"
                    class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
            </div>
            <div>
                <label for="password"
                    class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Contrasenya
                    *</label>
                <input type="password" id="password" name="password" required minlength="6" autocomplete="new-password"
                    class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
                <p class="text-xs text-slate-400 mt-1">Mínim 8 caràcters.</p>
            </div>
            <div>
                <label for="password_confirm"
                    class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Confirmar
                    contrasenya *</label>
                <input type="password" id="password_confirm" name="password_confirm" required minlength="6"
                    autocomplete="new-password"
                    class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
            </div>
        </div>

        <div>
            <label for="rol" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Rol
                *</label>
            <select id="rol" name="rol" required
                class="w-full bg-slate-50/70 border border-slate-300 focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 focus:bg-white rounded-xl px-3.5 py-2.5 text-slate-800 text-sm">
                <option value="" disabled <?= $rol === '' ? 'selected' : '' ?>>Selecciona un rol…</option>
                <option value="comercial" <?= $rol === 'comercial' ? 'selected' : '' ?>>Comercial</option>
                <option value="administrador" <?= $rol === 'administrador' ? 'selected' : '' ?>>Admin</option>
                <option value="gestor" <?= $rol === 'gestor' ? 'selected' : '' ?>>Gestor</option>
            </select>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="listado_usuarios.php"
                class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors">
                Cancel·lar
            </a>
            <button type="submit"
                class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-md shadow-indigo-500/20 transition-all">
                Crear usuari
            </button>
        </div>
    </form>

</main>

<!-- Peu de pàgina -->
<?php require_once __DIR__ . '/../../vistes/dashboard_peu.php';