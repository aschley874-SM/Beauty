<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "db.php"; // Vérifie bien que ton fichier s'appelle db.php

$erreur = "";
$etape = 1; 

// ÉTAPE 1 : VÉRIFICATION EMAIL
if (isset($_POST['verifier_email'])) {
    $email = trim($_POST['email']);
    if (!empty($email)) {
        // On cherche dans 'utilisateur'
        $stmt = $pdo->prepare("SELECT email FROM utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $_SESSION['email_en_cours'] = $email;
            $etape = 2;
        } else {
            $erreur = "⚠️ Cette adresse email n'existe pas.";
        }
    } else {
        $erreur = "⚠️ Veuillez entrer un email.";
    }
}

// ÉTAPE 2 : MISE À JOUR MOT DE PASSE
if (isset($_POST['changer_password'])) {
    $new_pass = trim($_POST['new_password']);
    $confirm_pass = trim($_POST['confirm_password']);
    $email_session = $_SESSION['email_en_cours'] ?? "";

    if (!empty($new_pass) && $new_pass === $confirm_pass) {
        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        
        // CORRECTION ICI : utilise 'motDePasse' avec les majuscules comme dans ta table
        $update = $pdo->prepare("UPDATE utilisateur SET motDePasse = ? WHERE email = ?");
        
        if ($update->execute([$new_hash, $email_session])) {
            unset($_SESSION['email_en_cours']);
            header("Location: connexion.php");
            exit();
        } else {
            $erreur = "❌ Erreur base de données.";
            $etape = 2;
        }
    } else {
        $erreur = "❌ Les mots de passe ne correspondent pas ou sont vides.";
        $etape = 2;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Récupération — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { margin: 0; min-height: 100vh; background-image: url('images/7.PNG'); background-size: cover; background-position: center; background-attachment: fixed; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; flex-direction: column; justify-content: center; align-items: center; }
        .box { background: rgba(255, 255, 255, 0.95); width: 90%; max-width: 420px; padding: 35px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h1 { color: #FF6B9D; letter-spacing: 2px; font-weight: bold; margin-bottom: 20px; }
        h2 { font-weight: bold; color: #FF6B9D; text-align: center; margin-bottom: 20px; }
        .btn-action { background: #FF6B9D; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: bold; width: 100%; }
        .form-control { padding: 12px; border-radius: 10px; }
        @media (max-width: 576px) { .box { padding: 20px; } }
    </style>
</head>
<body>
<div class="box">
    <?php if ($etape === 1): ?>
        <h2><i class="bi bi-key"></i> Mot de passe</h2>
        <p class="text-muted text-center small mb-4">Entrez votre email pour réinitialiser.</p>
    <?php else: ?>
        <h2><i class="bi bi-lock"></i> Nouveau mot de passe</h2>
        <p class="text-muted text-center small mb-4">Définissez votre nouveau code d'accès.</p>
    <?php endif; ?>

    <?php if(!empty($erreur)): ?>
        <div class="alert alert-danger small text-center"><i class="bi bi-exclamation-triangle"></i> <?= $erreur ?></div>
    <?php endif; ?>

    <?php if ($etape === 1): ?>
        <form method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <button type="submit" name="verifier_email" class="btn btn-action w-100">Vérifier <i class="bi bi-arrow-right"></i></button>
            
            <div class="text-center mt-3">
                <a href="connexion.php" class="text-secondary text-decoration-none small">
                    <i class="bi bi-arrow-left"></i> Retour à la connexion
                </a>
            </div>
        </form>
    <?php else: ?>
        <form method="POST">
            <input type="password" name="new_password" class="form-control mb-3" placeholder="Nouveau mot de passe" required>
            <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirmez" required>
            <button type="submit" name="changer_password" class="btn btn-action w-100">Enregistrer</button>

            <div class="text-center mt-3">
                <a href="recuperation_mdp.php" class="text-danger text-decoration-none small">
                    <i class="bi bi-x-circle"></i> Annuler le changement
                </a>
            </div>
        </form>
    <?php endif; ?>
</div>

</body>
</html>