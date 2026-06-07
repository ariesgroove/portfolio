<?php
session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../composants/fonctions.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../connexion.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: liste.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM demandes_projet WHERE id = ?");
$stmt->execute([$id]);
$demande = $stmt->fetch();
if (!$demande) {
    header("Location: liste.php");
    exit;
}

$stmt = $pdo->prepare("UPDATE demandes_projet SET lu = 1 WHERE id = ?");
$stmt->execute([$id]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voir la demande</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="../projets/liste.php">Projets</a></li>
            <li><a href="../demandes/liste.php">Demandes</a></li>
            <li><a href="../messages/liste.php">Messages</a></li>
            <li><a href="../deconnexion.php">Déconnexion</a></li>
        </ul>
    </nav>
    <section class="section">
        <h2 class="title">Détails de la demande</h2>
        <div class="demande-details">
            <p><strong>Nom :</strong> <?= nettoyer($demande['nom']) ?></p>
            <p><strong>Email :</strong> <?= nettoyer($demande['email']) ?></p>
            <p><strong>Type de projet :</strong> <?= nettoyer($demande['type_projet']) ?></p>
            <p><strong>Budget :</strong> <?= nettoyer($demande['budget']) ?></p>
            <p><strong>Description :</strong><br><?= nl2br(nettoyer($demande['description'])) ?></p>
        </div>

        <a href="liste.php" class="btn" style="margin-top: 20px;">Retour à la liste</a>
    </section>
</body>
</html>