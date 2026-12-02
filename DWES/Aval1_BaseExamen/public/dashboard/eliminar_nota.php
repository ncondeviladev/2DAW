<?php

require_once __DIR__ . '/../../config/bootstrap.php';

use App\Model\Nota;

requereixLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: leads.php');
    exit;
}


$leadId = $_POST['lead_id'] ?? 0;
$notaId = $_POST['nota_id'] ?? 0;
$usuari = $usuariDAO->findById($_SESSION['usuari_id']);

try {
    $lead = $leadDAO->findById($leadId);

    if($lead === null) {
        $errors['lead'] = 'El lead no és vàlid';
    }
    
    $nota = $notaDAO->findById($notaId);

    if($nota === null) {
        $errors['nota'] = 'La nota no és vàlida';
    }

    if($nota->getUsuariId()!== $usuari->getId() && $usuari->getRol() !== 'administrador') {
        $errors['permisos'] = 'No tens permisos per realitzar aquesta acció';
    }

    
} catch (PDOException $e) {
    error_log($e->getMessage());
    $errors['bd'] = 'No s\'ha pogut guardar la sol·licitud. Torna-ho a provar més tard.';
}


if (empty($errors)) {
    try {
        $notaDAO->delete($nota->getId());

        header("Location: lead.php?id={$leadId}&desat=1");
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors['bd'] = 'No s\'ha pogut guardar la sol·licitud. Torna-ho a provar més tard.';
    }
}

$_SESSION['errors'] = $errors;

header("Location: lead.php?id={$leadId}");
exit;
