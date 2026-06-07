<?php
session_start();
require __DIR__ . '/../../composants/fonctions.php';
require __DIR__ . '/../../config/connexion.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit;
}

$demandes = $pdo->query('SELECT * FROM demandes_projet ORDER BY date_demande DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes - Admin</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="../projets/liste.php">Projets</a></li>
            <li><a href="../utilisateurs/liste.php">Utilisateurs</a></li>
            <li><a href="../messages/liste.php">Messages</a></li>
            <li><a href="liste.php" class="actif">Demandes</a></li>
            <li><a href="../deconnexion.php">Déconnexion</a></li>
        </ul>
    </nav>

    <section class="section">
        <h2 class="title">Demandes de projet</h2>

        <table border="1" cellpadding="8" style="width:100%; margin-top:20px;">
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Type</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
            <?php foreach ($demandes as $demande): ?>
            <tr style="<?= $demande['lu'] == 0 ? 'font-weight:bold;' : '' ?>">
                <td><?= nettoyer($demande['nom']) ?></td>
                <td><?= nettoyer($demande['email']) ?></td>
                <td><?= nettoyer($demande['type_projet']) ?></td>
                <td><?= nettoyer($demande['date_demande']) ?></td>
                <td><?= $demande['lu'] == 0 ? ' Non lu' : ' Lu' ?></td>
                <td><a href="voir.php?id=<?= $demande['id'] ?>"> Voir</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>
</body>
</html>