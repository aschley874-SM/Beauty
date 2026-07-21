<?php 
require_once 'db.php'; 

$message = "";
$showModal = false; // Variable pour déclencher le modal

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $adresse = $_POST['adresse'];
    $ville = $_POST['ville'];
    $password = password_hash($_POST['motDePasse'], PASSWORD_DEFAULT);

    $telephone = trim($_POST['telephone']); // Supprime les espaces inutiles

// Nettoyage pour la vérification du numéro interdit
// On enlève le +221 ou les espaces pour comparer avec le numéro interdit
$num_clean = str_replace(['+221', ' ', '-'], '', $telephone);

if ($num_clean == '787114649') {
        $message = "Ce numéro de téléphone n'est pas autorisé.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, email, telephone, adresse, ville, motDePasse, typeCompte, statutCompte) VALUES (?, ?, ?, ?, ?, ?, ?, 'Acheteur', 'Actif')");
if ($stmt->execute([$nom, $prenom, $email, $telephone, $adresse, $ville, $password])) {
    $showModal = true;
} else {
            $message = "Erreur lors de l'inscription.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
   body { 
        background-image: url('images/4.PNG'); 
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        margin: 0;
        font-family: 'Plus Jakarta Sans', sans-serif; 
    }

    /* Le conteneur qui centre tout verticalement et horizontalement */
    .main-wrapper {
        min-height: 100vh;
        display: flex;
        flex-direction: column; /* Empile le titre et la carte */
        align-items: center;    /* Centre horizontalement */
        justify-content: center; /* Centre verticalement */
        padding: 20px;
    }

    .register-card { 
        background: rgba(255, 255, 255, 0.95); 
        border-radius: 40px; 
        padding: 40px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        width: 100%;
        max-width: 600px; 
    }
	/* Ajoute cela dans ton style pour un meilleur alignement de l'icône */
.position-relative span {
    user-select: none; /* Empêche de sélectionner le texte de l'icône */
    opacity: 0.6;
    transition: opacity 0.2s;
}
.position-relative span:hover {
    opacity: 1;
}

    .btn-primary { background-color: #FF6B9D; border: none; }
    .btn-primary:hover { background-color: #ff4d88; }
    
    /* 3. Media Query simplifiée : on laisse la carte s'auto-ajuster */
    @media (max-width: 576px) {
        .register-card { 
            padding: 25px; /* Un peu moins de padding sur très petit écran */
            border-radius: 30px; /* Arrondis légèrement plus petits pour le mobile */
        }
    }
</style>
</head>
<body>
<div class="main-wrapper">
        <div class="text-center mt-2 mb-4">
            <h1 class="fw-bold" style="color: #FF6B9D; letter-spacing: 2px;">TRUE BEAUTY</h1>
        </div>

        <div class="register-card">
            <h2 class="text-center fw-bold mb-4" style="color: #FF6B9D;">Créer un compte</h2>
        
        <?php if($message): ?> <div class="alert alert-danger"><?= $message ?></div> <?php endif; ?>

        <form method="POST">
		<input type="text" name="fake_user" style="display:none" autocomplete="username">
        <input type="password" name="fake_pass" style="display:none" autocomplete="new-password">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Numéro de téléphone</label>
                    <input type="tel" name="telephone" class="form-control" required placeholder="Ex: 77 000 00 00 ou +221 77 000 00 00">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Ville</label>
                    <input type="text" name="ville" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Adresse</label>
                <input type="text" name="adresse" class="form-control" required>
            </div>
            <div class="mb-3 position-relative">
             <label>Mot de passe</label>
             <input type="password" id="pass" name="motDePasse" class="form-control" required>
            <span onclick="togglePass()" style="position: absolute; right: 15px; top: 38px; cursor: pointer;">👁️</span>
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-pill">S'inscrire</button>
        </form>
        <p class="text-center mt-3">Déjà inscrit ? <a href="connexion.php" class="text-decoration-none" style="color: #FF6B9D;">Connectez-vous</a></p>
        
        <div class="text-center mt-3">
            <a href="javascript:history.back()" class="text-secondary text-decoration-none">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>
</div>
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 40px; border: none; padding: 20px;">
      <div class="modal-body text-center">
        
        <img src="images/12.PNG" alt="Succès" class="img-fluid mb-3" style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%;">
        
        <h3 class="fw-bold">Inscription réussie !</h3>
        <p class="text-muted">Bienvenue dans la communauté True Beauty.</p>
        <a href="connexion.php" class="btn btn-primary w-100 rounded-pill py-2">Aller à la connexion</a>
      </div>
    </div>
  </div>
</div>
<?php if ($showModal): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var myModal = new bootstrap.Modal(document.getElementById('successModal'));
        myModal.show();
    });
</script>
<?php endif; ?>
<script>
function togglePass() {
    var x = document.getElementById("pass");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePass() {
    var x = document.getElementById("pass");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>
</body>
</body>
</html>