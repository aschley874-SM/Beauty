<?php
session_start();
require_once "db.php";

$totalAcheteurs = $pdo->query("SELECT COUNT(*) FROM utilisateur WHERE typeCompte = 'Acheteur'")->fetchColumn();
$totalVendeurs = $pdo->query("SELECT COUNT(*) FROM utilisateur WHERE typeCompte = 'Vendeur'")->fetchColumn();
// Traitement du formulaire d'avis
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['envoyer_avis'])) {
    $idProduit = 1; // Tu peux rendre ceci dynamique si nécessaire
    $note = (int)$_POST['note'];
    $commentaire = htmlspecialchars($_POST['commentaire']);
    
    $insertAvis = $pdo->prepare("INSERT INTO avis (idUtilisateur, idProduit, note, commentaire, dateAvis) VALUES (?, ?, ?, ?, NOW())");
    $insertAvis->execute([$_SESSION['idUtilisateur'], $idProduit, $note, $commentaire]);
    $message = "Merci pour votre avis !";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques & Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: url('images/1.PNG') no-repeat center center fixed; 
            background-size: cover; 
            min-height: 100vh; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .glass-card { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(15px); 
            border-radius: 30px; 
            padding: 40px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
        .pink-block {
            background: rgba(255, 107, 157, 0.15); 
            border: 1px solid rgba(255, 107, 157, 0.3);
            border-radius: 20px;
            padding: 15px;
            margin-bottom: 10px;
        }
        @media (max-width: 576px) { .glass-card { padding: 20px; } }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 glass-card text-center">
                <h2 class="fw-bold mb-4">Tableau D'affichage</h2>
                
                <div class="row mb-4">
                    <div class="col-6">
                        <div class="pink-block">
                            <h5 class="text-secondary">Acheteurs</h5>
                            <p class="fs-2 fw-bold" style="color: #FF6B9D;"><?= $totalAcheteurs ?></p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="pink-block">
                            <h5 class="text-secondary">Vendeurs</h5>
                            <p class="fs-2 fw-bold" style="color: #FF6B9D;"><?= $totalVendeurs ?></p>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="pink-block mt-4">
                    <h4 class="mb-3">Nos Coordonnées</h4>
                    <p class="mb-1">Email : <b>aschley874@gmail.com</b></p>
                    <p class="mb-0">WhatsApp : <b>+221787114649</b></p>
                </div>

                <!-- Formulaire d'avis -->
                <div class="pink-block mt-4 text-start">
                    <h4 class="mb-3">Laisser un avis</h4>
                    <?php if(isset($message)) echo "<div class='alert alert-success'>$message</div>"; ?>
                    
                    <form method="POST">
                        <select name="note" class="form-select mb-2" required>
                            <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                            <option value="4">⭐⭐⭐⭐ (Bien)</option>
                            <option value="3">⭐⭐⭐ (Correct)</option>
                            <option value="2">⭐⭐ (Moyen)</option>
                            <option value="1">⭐ (À améliorer)</option>
                        </select>
                        <textarea name="commentaire" class="form-control mb-2" placeholder="Votre message..." required></textarea>
                        <button type="submit" name="envoyer_avis" class="btn btn-pink w-100 rounded-pill">Envoyer mon avis</button>
                    </form>
                </div>

                <a href="Presentation.php" class="btn btn-dark rounded-pill mt-4 px-5">Retour Accueil</a>
            </div>
        </div>
    </div>
</body>
</html>