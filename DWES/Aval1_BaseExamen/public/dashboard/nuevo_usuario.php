
<?php

require_once __DIR__ . '/../../config/bootstrap.php';

use App\Model\Usuari;

requereixLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: leads.php');
    exit;
}
$errors = [];
$old = [];

$usuariId= $_POST['id'] ?? 0;
$nom = trim($_POST['nom_usuari'] ?? '');
$contrasenya = trim($_POST['password'] ?? '');
$contrasenyaConf = trim($_POST['password_confirm'] ?? '');
$rol = trim($_POST['rol'] ?? '');
$email = trim($_POST['email'] ?? '');

try {
    $usuari = $usuariDAO->findById($usuariId);

    if($usuari === null) {
        $errors['usuari'] = "El usuari no es vàlid";
    }
    if($nom === '' || mb_strlen($nom) < 5 || $usuariDAO->comprovarSiExistixNomUsuari($nom)) {
        $errors['usuari'] = "El usuari deu contrindre cinc caràcters i no ha d'existir.";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL || $usuariDAO->comprovarSiExistixEmail($email))) {
        $errors['email'] = "Error en format de email o ja existeix.";
    }
    if(mb_strlen($contrasenya) < 6) {
        $errors['email'] = "El email ha de ser de 6 o mes caracters.";
    }
    if($contrasenya !== $contrasenyaConf) {
        $errors['contrasenya'] = "La contrasenya no coincideix.";
    }
    if($rol !== 'comercial' || $rol !== "administrador" || $rol !== "gestor") {
        $errors['rol'] = "El rol no es vàlid.";
    }


}catch (PDOException $e) {
    error_log($e->getMessage());
    $errors['bd'] = 'No s\'ha pogut guardar la sol·licitud. Torna-ho a provar més tard.';
}

if (empty($errors)) {
    $usuari = new Usuari(
        usuari: $nom,
        contrasenya: password_hash($contrasenya, PASSWORD_DEFAULT),
        rol: $rol,
        email: $email
    );
    try{
        $usuariDAO->insert($usuari);

        header('Location: listado_usuarios.php');
        exit;
    }catch (PDOException $e) {
        error_log($e->getMessage());
        $errors['bd'] = 'No s\'ha pogut guardar la sol·licitud. Torna-ho a provar més tard.';
    }
}
$_SESSION['old'] = $old;
$_SESSION['errors'] = $errors;

header('Location: listado_usuarios.php');
        exit;



?>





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
    <?php require_once __DIR__ . '/../../vistes/dashboard_capcalera.php'; ?>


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

<?php require_once __DIR__ . '/../../vistes/dashboard_peu.php';