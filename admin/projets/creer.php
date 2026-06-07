<?php
session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../composants/fonctions.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../connexion.php");
    exit;
}

$erreurs = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        die('Requête invalide.');
    }

    $titre = nettoyer($_POST['titre'] ?? '');
    $description  = nettoyer($_POST['description']  ?? '');
    $technologies = nettoyer($_POST['technologies'] ?? '');
    $lien = nettoyer($_POST['lien'] ?? '');
    $image = null;

    if (!champ_requis($titre)) $erreurs[] = 'Le titre est obligatoire.';
    if (!champ_requis($description))  $erreurs[] = 'La description est obligatoire.';
    if (!champ_requis($technologies)) $erreurs[] = 'Les technologies sont obligatoires.';

    if (!empty($_FILES['image']['name'])) {
        $extensions_autorisees = array('jpg', 'jpeg', 'png', 'webp', 'gif');
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $extensions_autorisees)) {
            $erreurs[] = 'Format d\'image non autorisé.';
        } else {
            $nom_fichier = uniqid() . '.' . $extension;
            if (move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../image/projets/' . $nom_fichier)) {
    $image = $nom_fichier;
} else {
    $erreurs[] = 'Erreur lors de l\'upload de l\'image.';
}
            $image = $nom_fichier;
        }
    }

    if (empty($erreurs)) {
        $stmt = $pdo->prepare('INSERT INTO projets (titre, description, technologies, lien, image) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute(array($titre, $description, $technologies, $lien, $image));
        header('Location: liste.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un projet - Admin</title>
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
            <li><a href="../deconnexion.php">Déconnexion</a></li>
        </ul>
    </nav>

    <section class="section">
        <h2 class="title">Ajouter un projet</h2>

        <?php if (!empty($erreurs)): ?>
            <ul class="message-erreur">
                <?php foreach ($erreurs as $erreur): ?>
                    <li> <?= $erreur ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="contact-form" method="POST" action="creer.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= generer_csrf() ?>">
            <input type="text" name="titre" placeholder="Titre du projet" required>
            <textarea name="description"  placeholder="Description" required></textarea>
            <input type="text" name="technologies" placeholder="Technologies (ex: PHP, MySQL)" required>
            <input type="text" name="lien" placeholder="Lien externe (optionnel)">
            <label>Image du projet :</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif">
            <button type="submit">Ajouter le projet</button>
        </form>
    </section>
</body>
</html>