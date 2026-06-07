 <?php
session_start();
require __DIR__ . '/../../composants/fonctions.php';
require __DIR__ . '/../../config/connexion.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit;
}

$projets = $pdo->query('SELECT * FROM projets ORDER BY date_creation DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets - Admin</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="liste.php" class="actif">Projets</a></li>
            <li><a href="../utilisateurs/liste.php">Utilisateurs</a></li>
            <li><a href="../messages/liste.php">Messages</a></li>
            <li><a href="../demandes/liste.php">Demandes</a></li>
            <li><a href="../deconnexion.php"> Déconnexion</a></li>
        </ul>
    </nav>

    <section class="section">
        <h2 class="title">Gestion des projets</h2>
        <a href="creer.php" class="btn">+ Ajouter un projet</a>

        <table border="1" cellpadding="8" style="width:100%; margin-top:20px;">
            <tr>
                <th>Titre</th>
                <th>Technologies</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($projets as $projet): ?>
            <tr>
                <td><?= nettoyer($projet['titre']) ?></td>
                <td><?= nettoyer($projet['technologies']) ?></td>
                <td><?= nettoyer($projet['date_creation']) ?></td>
                <td>
                    <a href="modifier.php?id=<?= $projet['id'] ?>">✏️ Modifier</a>
                    &nbsp;
                    <form method="POST" action="supprimer.php" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= generer_csrf() ?>">
                        <input type="hidden" name="id" value="<?= $projet['id'] ?>">
                        <button type="submit" onclick="return confirm('Supprimer ce projet ?')">🗑️ Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>
</body>
</html>