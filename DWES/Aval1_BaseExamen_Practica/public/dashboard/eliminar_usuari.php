<?php

require_once __DIR__ . '/../../config/bootstrap.php';

use App\Model\Usuari;

requereixLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listado_usuarios.php');
    exit;
}

$usuariId = (int) ($_POST['usuari_id'] ?? 0);

try {
    $usuari = $usuariDAO->findById($usuariId);

    if ($usuari === null) {
        $_SESSION['msg_error'] = "No es troba el usuari";
    } else if ($_SESSION['rol'] !== Usuari::ROL_ADMINISTRADOR) {
        $_SESSION['msg_error'] = "Sols el administrador pot borrar usuaris";
    } else if ($_SESSION['usuari_id'] === $usuariId) {
        $_SESSION['msg_error'] = "No es pot elimianr el mateix usuari logegat";
    }

    if (empty($_SESSION['msg_error'])) {
        $usuariDAO->delete($usuariId);
        $_SESSION['msg_exit'] = "Usuari eliminat correctament";
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION['msg_error'] = 'No s\'ha pogut guardar la sol·licitud. Torna-ho a provar més tard.';
}

header("Location: listado_usuarios.php");
exit;
