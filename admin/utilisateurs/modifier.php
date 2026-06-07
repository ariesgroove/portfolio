<?php
session_start();
require __DIR__ . '/../../composants/fonctions.php';
require __DIR__ . '/../../config/connexion.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: liste.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM administrateurs WHERE id = ?');
$stmt->execute(array($id));
$admin = $stmt->fetch();

if (!$admin) {
    header('Location: liste.php');
    exit;
}

$erreurs = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        die('Requête invalide.');
    }

    $prenom  = nettoyer($_POST['prenom'] ?? '');
    $nom = nettoyer($_POST['nom'] ?? '');
    $email = nettoyer($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (!champ_requis($prenom)) $erreurs[] = 'Le prénom est obligatoire.';
    if (!champ_requis($nom)) $erreurs[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'L\'email est invalide.';

    if (empty($erreurs)) {
        if (!empty($mot_de_passe)) {
            $hash = password_hash($mot_de_passe, PASSWORD_BCRYPT);
        } else {
            $hash = $admin['mot_de_passe'];
        }

        $stmt = $pdo->prepare('UPDATE administrateurs SET prenom = ?, nom = ?, email = ?, mot_de_passe = ? WHERE id = ?');
        $stmt->execute(array($prenom, $nom, $email, $hash, $id));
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
    <title>Modifier un utilisateur - Admin</title>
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
        <h2 class="title">Modifier l'utilisateur</h2>

        <?php if (!empty($erreurs)): ?>
            <ul class="message-erreur">
                <?php foreach ($erreurs as $erreur): ?>
                    <li> <?= $erreur ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="contact-form" method="POST" action="modifier.php?id=<?= $id ?>">
            <input type="hidden" name="csrf_token" value="<?= generer_csrf() ?>">
            <input type="text" name="prenom" placeholder="Prénom" value="<?= nettoyer($admin['prenom']) ?>" required>
            <input type="text" name="nom" placeholder="Nom" value="<?= nettoyer($admin['nom']) ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?= nettoyer($admin['email']) ?>" required>
            <input type="password" name="mot_de_passe" placeholder="Nouveau mot de passe (optionnel)">
            <button type="submit">Enregistrer</button>
        </form>
    </section>
</body>
</html>