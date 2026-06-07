<?php
session_start();
require __DIR__ . '/../config/connexion.php';
require __DIR__ . '/../composants/fonctions.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        die('Requête invalide.');
    }

    $email        = nettoyer($_POST['email']    ?? '');
    $mot_de_passe = $_POST['password']          ?? '';

    $stmt = $pdo->prepare('SELECT * FROM administrateurs WHERE email = ?');
    $stmt->execute(array($email));
    $admin = $stmt->fetch();

    if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']     = $admin['id'];
        $_SESSION['admin_prenom'] = $admin['prenom'];
        header('Location: dashboard.php');
        exit;
    } else {
        $erreur = 'Identifiants invalides.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Connexion</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <section class="section">
        <h2 class="title">Espace Administration</h2>

        <?php if ($erreur): ?>
            <p class="message-erreur">❌ <?= $erreur ?></p>
        <?php endif; ?>

        <form class="contact-form" method="POST" action="connexion.php">
            <input type="hidden"   name="csrf_token" value="<?= generer_csrf() ?>">
            <input type="email"    name="email"       placeholder="Votre email"        required>
            <input type="password" name="password"    placeholder="Votre mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>
    </section>
</body>
</html>