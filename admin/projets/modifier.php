<?php
session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../composants/fonctions.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: liste.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM projets WHERE id = ?');
$stmt->execute(array($id));
$projet = $stmt->fetch();

if (!$projet) {
    header('Location: liste.php');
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
    $image = $projet['image'];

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
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../image/projets/' . $nom_fichier);
            $image = $nom_fichier;
        }
    }

    if (empty($erreurs)) {
        $stmt = $pdo->prepare('UPDATE projets SET titre = ?, description = ?, technologies = ?, lien = ?, image = ? WHERE id = ?');
        $stmt->execute(array($titre, $description, $technologies, $lien, $image, $id));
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
    <title>Modifier un projet - Admin</title>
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
        <h2 class="title">Modifier le projet</h2>

        <?php if (!empty($erreurs)): ?>
            <ul class="message-erreur">
                <?php foreach ($erreurs as $erreur): ?>
                    <li> <?= $erreur ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="contact-form" method="POST" action="modifier.php?id=<?= $id ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= generer_csrf() ?>">
            <input type="text"  name="titre" placeholder="Titre" =" value="<?= nettoyer($projet['titre']) ?>" required>
            <textarea name="description"  placeholder="Description"  required><?= nettoyer($projet['description']) ?></textarea>
            <input type="text"  name="technologies" placeholder="Technologies" value="<?= nettoyer($projet['technologies']) ?>" required>
            <input type="text"  name="lien" placeholder="Lien externe" value="<?= nettoyer($projet['lien']) ?>">
            <?php if ($projet['image']): ?>
                <p>Image actuelle : <img src="../../images/projets/<?= nettoyer($projet['image']) ?>" style="height:80px;"></p>
            <?php endif; ?>
            <label>Nouvelle image (optionnel) :</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif">
            <button type="submit">Enregistrer</button>
        </form>
    </section>
</body>
</html>