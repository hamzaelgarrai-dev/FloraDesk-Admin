<?php
echo '<pre>'; var_dump($_SERVER['REQUEST_METHOD'], $_POST); echo '</pre>'; exit;
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/plantes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0 || getPlante($id) === null) {
    $_SESSION['erreur'] = 'Plante introuvable.';
} elseif (deletePlante($id)) {
    $_SESSION['message'] = 'Plante supprimée avec succès.';
} else {
    $_SESSION['erreur'] = 'Cette plante a déjà été commandée : suppression impossible.';
}

header('Location: /index.php');
exit;