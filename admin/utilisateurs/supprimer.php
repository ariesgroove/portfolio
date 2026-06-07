<?php
session_start();
require __DIR__ . '/../config/connexion.php';
require __DIR__ . '/../composants/fonctions.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../connexion.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Location: liste.php");
    exit();
}

if (!verifier_csrf_token($_POST['csrf_token'] ?? '')) {
    die("Request invalide.");
}

$id = $_GET['id'] ?? null;

if ($id && $id === $_SESSION['admin_id']) {
    $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $stmt->execute([$id]);
}

    header("Location: liste.php");
    exit();
