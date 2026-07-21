<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();


require_once 'db.php'; 

$message_erreur = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Vérifie bien que la colonne s'appelle motDePasse ici aussi
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérification des identifiants
if ($user && password_verify($password, $user['motDePasse'])) {
    
    // Vérification du statut une fois que le mot de passe est validé
    if ($user['statutCompte'] === 'Suspendu') {
        $message_erreur = "Votre compte est suspendu. Contactez l'administration.";
    } else {
        // Accès autorisé
        $_SESSION['idUtilisateur'] = $user['idUtilisateur'];
        $_SESSION['typeCompte'] = $user['typeCompte'];
        header('Location: profil.php');
        exit();
    }
    
} else {
    // Si l'email n'existe pas OU le mot de passe est faux
    $message_erreur = "Email ou mot de passe incorrect.";
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
body{
    background-image:url('images/12 (2).PNG');
    background-size:90%;
    background-repeat:no-repeat;
    background-position:center;
    background-color:#fce4ec;
	font-family: 'Plus Jakarta Sans', sans-serif;
}
        .login-card { 
            background: rgba(255, 255, 255, 0.9); /* Un peu transparent pour voir le fond */
            border-radius: 40px; 
            padding: 50px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            max-width: 450px; 
            margin: 100px auto; 
        }
        .btn-primary { background-color: #FF6B9D; border: none; }
        .btn-primary:hover { background-color: #ff4d88; }
        
        @media (max-width: 576px) {
            .login-card { margin: 20px; padding: 30px; }
        }
    </style>
</head>
<body>
<div class="text-center mt-2 mb-2">
    <h1 class="fw-bold" style="color: #FF6B9D; letter-spacing: 2px;">TRUE BEAUTY</h1>
</div>

<div class="container">
    <div class="login-card">
        <h2 class="text-center fw-bold mb-4" style="color: #FF6B9D;">Connexion</h2>
        
        <!-- Affichage de l'erreur si besoin -->
        <?php if($message_erreur): ?>
            <div class="alert alert-danger"><?= $message_erreur ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'compte_suspendu'): ?>
        <div class="alert alert-danger">Votre compte a été suspendu par l'administration.</div>
         <?php endif; ?>
        <form method="POST">
		 <input type="text" name="fake_user" style="display:none" autocomplete="username">
        <input type="password" name="fake_pass" style="display:none" autocomplete="new-password">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-pill">Se connecter</button>
        </form>
        <p class="text-center mt-3">
    <a href="inscription.php" class="text-decoration-none" style="color: #FF6B9D; font-weight: 600;">Pas encore de compte ? Inscrivez-vous</a>
    <br>
    <a href="recuperation_mdp.php" class="text-decoration-none text-secondary" style="font-size: 0.85rem;">Mot de passe oublié ?</a>
</p>
<div class="text-center mt-4">
    <a href="Presentation.php" class="text-secondary text-decoration-none" style="font-size: 0.9rem;">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>
    </div>
</div>

</body>
</html>