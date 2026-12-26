<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/plantes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0 || getPlante($id) === null) {
    $_SESSION['erreur'] = 'Plant not found.';
} elseif (deletePlante($id)) {
    $_SESSION['message'] = 'Plant successfully deleted.';
} else {
    $_SESSION['erreur'] = 'This plant has already been ordered and cannot be deleted.';
}

header('Location: /index.php');
exit;