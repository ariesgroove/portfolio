<?php
session_start();
require __DIR__ . '/../config/connexion.php';
require __DIR__ . '/../composants/fonctions.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../connexion.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Location: liste.php");
    exit();
}

if (!verifier_csrf_token($_POST['csrf_token'] ?? '')) {
    die("Request invalide.");
}

$id = $_GET['id'] ?? null;
if (!$id) {

$stmt = $pdo->prepare("SELECT image FROM projets WHERE id = ?");
$stmt->execute(array ($id));
$projet = $stmt->fetch();

if ($projet && $projet['image']) {
    $chemin = __DIR__ . '/../images/projets/' . $projet['image'];
    if (file_exists($chemin)) {
        unlink($chemin);
    }
}

$stmt = $pdo->prepare("DELETE FROM projets WHERE id = ?");
$stmt->execute(array ($id));
}
header("Location: liste.php");
exit();