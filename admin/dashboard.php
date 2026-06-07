<?php
session_start();
require __DIR__ . '/../config/connexion.php';
require __DIR__ . '/../composants/fonctions.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: connexion.php");
    exit();
}

$nb_projets = $pdo->query("SELECT COUNT(*) FROM projets")->fetchColumn();
$nb_messages = $pdo->query("SELECT COUNT(*) FROM messages_contact WHERE lu = 0")->fetchColumn();
$nb_demandes = $pdo->query("SELECT COUNT(*) FROM demandes_projet WHERE lu = 0")->fetchColumn();

$visites = $pdo->query("SELECT * FROM visites ORDER BY date_visite DESC LIMIT 5")->fetchAll();

$dernieres_demandes = $pdo->query("SELECT * FROM demandes_projet ORDER BY date_demande DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="projets/liste.php">Projets</a></li>
            <li><a href="utilisateurs/liste.php">Utilisateurs</a></li>
            <li><a href="messages/liste.php">Messages</a></li>
            <li><a href="demandes/liste.php">Demandes</a></li>
            <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
    </nav>
    <section class="section">
        <h2 class="title">Bonjour, <?= nettoyer($_SESSION['admin_prenom']) ?></h2>
        <div class="projects-grid">
            <div class="project-card">
                <h3>Projets</h3>
                <p><?= $nb_projets ?> projets publiés</p>
            </div>
            <div class="project-card">
                <h3>Messages non lus</h3>
                <p><?= $nb_messages ?> messages</p>
            </div>
            <div class="project-card">
                <h3>Demandes non lues</h3>
                <p><?= $nb_demandes ?> demandes</p>
            </div>
        </div>
        <h3 style="margin-top: 20px;">5 dernières_visites</h3>
        <table border="1" cellpadding="10" style="margin-top: 20px;"width="100%;">
                <tr>
                    <th>IP</th>
                    <th>Date</th>
                    <th>Page</th>
                </tr>
                <?php foreach ($visites as $visite): ?>
                    <tr>
                        <td><?= nettoyer($visite['adresse_ip']) ?></td>
                        <td><?= nettoyer($visite['date_visite']) ?></td>
                        <td><?= nettoyer($visite['page']) ?></td>
                    </tr>
                <?php endforeach; ?>
        </table>
        <h3 style="margin-top: 20px;">5 dernières demandes de projet</h3>
        <table border="1" cellpadding="10" style="margin-top: 20px;" width="100%;">
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Type de projet</th>
                    <th>Date</th>
                </tr>
                <?php foreach ($dernieres_demandes as $demande): ?>
                    <tr>
                        <td><?= nettoyer($demande['nom']) ?></td>
                        <td><?= nettoyer($demande['email']) ?></td>
                        <td><?= nettoyer($demande['type_projet']) ?></td>
                        <td><?= nettoyer($demande['date_demande']) ?></td>
                    </tr>
                <?php endforeach; ?>
        </table>
    </section>
</body>
</html>
