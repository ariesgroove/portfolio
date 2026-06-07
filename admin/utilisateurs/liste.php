<?php
session_start();
require __DIR__ . '/../../composants/fonctions.php';
require __DIR__ . '/../../config/connexion.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit;
}

$admins = $pdo->query('SELECT * FROM administrateurs ORDER BY date_creation DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs - Admin</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="../projets/liste.php">Projets</a></li>
            <li><a href="liste.php" class="actif">Utilisateurs</a></li>
            <li><a href="../messages/liste.php">Messages</a></li>
            <li><a href="../demandes/liste.php">Demandes</a></li>
            <li><a href="../deconnexion.php"> Déconnexion</a></li>
        </ul>
    </nav>

    <section class="section">
        <h2 class="title">Gestion des utilisateurs</h2>
        <a href="creer.php" class="btn">+ Ajouter un utilisateur</a>

        <table border="1" cellpadding="8" style="width:100%; margin-top:20px;">
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Date création</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($admins as $admin): ?>
            <tr>
                <td><?= nettoyer($admin['prenom']) ?></td>
                <td><?= nettoyer($admin['nom']) ?></td>
                <td><?= nettoyer($admin['email']) ?></td>
                <td><?= nettoyer($admin['date_creation']) ?></td>
                <td>
                    <a href="modifier.php?id=<?= $admin['id'] ?>"> Modifier</a>
                    &nbsp;
                    <?php if ($admin['id'] !== $_SESSION['admin_id']): ?>
                    <form method="POST" action="supprimer.php" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= generer_csrf() ?>">
                        <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                        <button type="submit" onclick="return confirm('Supprimer cet administrateur ?')"> Supprimer</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>
</body>
</html>