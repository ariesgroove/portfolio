<?php
session_start();
require __DIR__ . '/../config/connexion.php';
require __DIR__ . '/../composants/fonctions.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: connexion.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: liste.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM projets WHERE id = ?");
$stmt->execute([$id]);
$projet = $stmt->fetch();
if (!$projet) {
    header("Location: liste.php");
    exit;
}

$erreur = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf_token($_POST['csrf_token'] ?? '')) {
        die("Request invalide.");
    } 
        $titre = nettoyer($_POST['titre'] ?? '');
        $description = nettoyer($_POST['description'] ?? '');
        $technologies = nettoyer($_POST['technologies'] ?? '');
        $lien = nettoyer($_POST['lien'] ?? '');
        $image = $projet['image'];

        if (!champ_requis($titre)) {
            $erreur[] = "Le titre est requis.";
        }
        if (!champ_requis($description)) {
            $erreur[] = "La description est requise.";

        }
        if (!champ_requis($technologies)) {
            $erreur[] = "Les technologies utilisées sont requises.";
        }
        if (!empty($_FILES['image']['name'])) {
            $extensions_autorisees = ['jpg', 'jpeg', 'png', 'gif'];
            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            if (!in_array($extension, $extensions_autorisees)) {
                $erreur[] = "Format non supporté.";
            } else {
                $nom_image = uniqid() . '.' . $extension;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../images/projets/' . $nom_image);
                $image = $nom_image;
            }
        }

        if (empty($erreur)) {
            $stmt = $pdo->prepare("UPDATE projets SET titre = ?, description = ?, technologies = ?, lien = ?, image = ? WHERE id = ?");
            $stmt->execute([$titre, $description, $technologies, $lien, $image, $id]);
            header("Location: liste.php");
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le projet</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="../projets/liste.php">Projets</a></li>
            <li><a href="../demandes.php">Demandes</a></li>
            <li><a href="../messages.php">Messages</a></li>
            <li><a href="../deconnexion.php">Déconnexion</a></li>
        </ul>
    </nav>
    <section class="admin-section">
        <h2 class="title">Modifier le projet</h2>

        <?php if (!empty($erreur)): ?>
            <ul class="message-erreur">
                <?php foreach ($erreur as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" action="modifier.php?id=<?= $id ?>" enctype="multipart/form-data" class="contact-form">
            <input type="hidden" name="csrf_token" value="<?= generer_csrf_token() ?>">
            <input type="text" placeholder="Titre du projet" name="titre" value="<?= nettoyer($projet['titre']) ?>" required>
            <textarea placeholder="Description du projet" name="description" required><?= nettoyer($projet['description']) ?></textarea>
            <input type="text" placeholder="Technologies utilisées (séparées par des virgules)" name="technologies" value="<?= nettoyer($projet['technologies']) ?>" required>
            <input type="text" placeholder="Lien vers le projet (optionnel)" name="lien" value="<?= nettoyer($projet['lien']) ?>">
            <input type="file" name="image">
            <?php if ($projet['image']): ?>
                <p>Image actuelle : <?= nettoyer($projet['image']) ?></p>
            <?php endif; ?>
            <button type="submit">Enregistrer les modifications</button>
        </form>
