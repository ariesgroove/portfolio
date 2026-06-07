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

$stmt = $pdo->prepare("SELECT * FROM messages_contact WHERE id = ?");
$stmt->execute([$id]);
$message = $stmt->fetch();
if (!$message) {
    header("Location: liste.php");
    exit;
}

$stmt = $pdo->prepare("UPDATE messages_contact SET lu = 1 WHERE id = ?");
$stmt->execute([$id]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voir le message</title>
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
        <h2 class="title">Détails du message</h2>
        <div class="message-details">
            <p><strong>Nom :</strong> <?= nettoyer($message['nom']) ?></p>
            <p><strong>Email :</strong> <?= nettoyer($message['email']) ?></p>
            <p><strong>Message :</strong><br><?= nl2br(nettoyer($message['message'])) ?></p>
        </div>

        <a href="liste.php" class="btn" style="margin-top: 20px;">Retour à la liste</a>
    </section>
</body>
</html>
