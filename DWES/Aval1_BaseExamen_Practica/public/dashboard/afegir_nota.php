<?php

require_once __DIR__ . '/../../config/bootstrap.php';

use App\Model\Nota;

requereixLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: leads.php');
    exit;
}

$errors = [];
$old = [];

$leadId = $_POST['lead_id'] ?? 0;
$text = trim($_POST['text'] ?? '');

try {
    $lead = $leadDAO->findById($leadId);

    if($lead === null) {
        $errors['lead'] = 'El lead no és vàlid';
    }

    if ($text === '' && mb_strlen($text) > 500) {
        $errors['text'] = 'La nota introducida es obligatoria. Máximo 500 caracteres.';
        $old['text'] = $text;
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $errors['bd'] = 'No s\'ha pogut guardar la sol·licitud. Torna-ho a provar més tard.';
}


if (empty($errors)) {
    $nota = new Nota(text: $text, lead_id: $leadId, usuari_id: $_SESSION['usuari_id']);

    try {
        $notaDAO->insert($nota);

        header("Location: lead.php?id={$leadId}&desat=1");
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors['bd'] = 'No s\'ha pogut guardar la sol·licitud. Torna-ho a provar més tard.';
    }
}


$_SESSION['old'] = $old;
$_SESSION['errors'] = $errors;

header("Location: lead.php?id={$leadId}");
exit;
