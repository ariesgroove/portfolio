<?php
session_start();
require __DIR__ . '/../../composants/fonctions.php';
require __DIR__ . '/../../config/connexion.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit;
}

$messages = $pdo->query('SELECT * FROM messages_contact ORDER BY date_envoi DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="../projets/liste.php">Projets</a></li>
            <li><a href="../utilisateurs/liste.php">Utilisateurs</a></li>
            <li><a href="liste.php" class="actif">Messages</a></li>
            <li><a href="../demandes/liste.php">Demandes</a></li>
            <li><a href="../deconnexion.php"> Déconnexion</a></li>
        </ul>
    </nav>

    <section class="section">
        <h2 class="title">Messages de contact</h2>

        <table border="1" cellpadding="8" style="width:100%; margin-top:20px;">
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
            <?php foreach ($messages as $message): ?>
            <tr style="<?= $message['lu'] == 0 ? 'font-weight:bold;' : '' ?>">
                <td><?= nettoyer($message['nom']) ?></td>
                <td><?= nettoyer($message['email']) ?></td>
                <td><?= nettoyer($message['date_envoi']) ?></td>
                <td><?= $message['lu'] == 0 ? 'Non lu' : 'Lu' ?></td>
                <td><a href="voir.php?id=<?= $message['id'] ?>"> Voir</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>
</body>
</html>