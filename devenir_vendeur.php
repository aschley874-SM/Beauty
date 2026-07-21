<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['idUtilisateur'])) {
    header("Location: connexion.php");
    exit();
}

$idUser = $_SESSION['idUtilisateur'];
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = trim($_POST['numero'] ?? '');
    $categories = $_POST['categories'] ?? [];
    $numClean = preg_replace('/[^0-9]/', '', $numero); 

    // --- Validations ---
    if (empty($categories)) {
        $erreur = "Veuillez sélectionner au moins une catégorie.";
    } elseif (empty($numClean)) {
        $erreur = "Numéro de paiement invalide.";
    } elseif ($numClean === '787114649') {
        $erreur = "Ce numéro de paiement n'est pas autorisé.";
    }

    // --- Traitement ---
    if (!$erreur) {
        try {
            $pdo->beginTransaction(); 

            // 1. Photo de profil
            if (isset($_FILES['photo_profil']) && $_FILES['photo_profil']['error'] === 0) {
                $ext = strtolower(pathinfo($_FILES['photo_profil']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $dossier = "profils/";
                    if (!is_dir($dossier)) mkdir($dossier, 0777, true);
                    $nomFichier = "vendeur_" . $idUser . ".jpg";
                    if (move_uploaded_file($_FILES['photo_profil']['tmp_name'], $dossier . $nomFichier)) {
                        $pdo->prepare("UPDATE utilisateur SET photoProfil = ? WHERE idUtilisateur = ?")
                            ->execute([$dossier . $nomFichier, $idUser]);
                    }
                }
            }

            // 2. Mise à jour catégories
            $pdo->prepare("DELETE FROM vendeur_categorie WHERE idUtilisateur = ?")->execute([$idUser]);
            $stmtCat = $pdo->prepare("INSERT INTO vendeur_categorie (idUtilisateur, idCategorie) VALUES (?, ?)");
            foreach ($categories as $idCat) {
                $stmtCat->execute([$idUser, (int)$idCat]);
            }

            // 3. Gestion Abonnement (Correction : Uniquement demande en attente)
            // On nettoie les anciennes demandes non traitées
            $pdo->prepare("DELETE FROM demande_abonnement WHERE idUtilisateur = ? AND statut = 'En attente'")->execute([$idUser]);
            
            // On insère uniquement la demande de paiement. 
            // La table 'abonnement_vendeur' ne sera touchée que par l'Admin lors de la validation.
            $stmtDemande = $pdo->prepare("INSERT INTO demande_abonnement (idUtilisateur, numeroPayeur, montant, statut, dateDemande) VALUES (?, ?, 2500, 'En attente', NOW())");
            $stmtDemande->execute([$idUser, $numClean]);

            $pdo->commit(); 
            echo "<script>alert('Demande envoyée avec succès. Veuillez attendre la validation de l\'administration.'); window.location.href='profil.php';</script>";
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $erreur = "Erreur technique : " . $e->getMessage();
        }
    }
}

// Récupération des catégories pour l'affichage
$stmt = $pdo->query("SELECT idCategorie, nomCategorie, genre FROM categorie ORDER BY genre ASC");
$categoriesParGenre = [];
while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $categoriesParGenre[$cat['genre']][] = $cat;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Devenir Vendeur - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(15px); border-radius: 30px; border: 1px solid rgba(255,255,255,0.3); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .text-pink { color: #FF6B9D; }
        .btn-pink { background-color: #FF6B9D; color: white; border: none; }
        .btn-pink:hover { background-color: #ff4d88; color: white; }
        
        /* Media Queries */
        @media (max-width: 768px) {
            .glass-card { padding: 30px !important; }
            .form-control { width: 90% !important; }
            .display-3 { font-size: 2.5rem; }
        }
    </style>
</head>
<body class="p-3">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-5 glass-card text-center shadow-lg border-0">
                <a href="profil.php" class="text-start text-decoration-none mb-3"><i class="bi bi-arrow-left"></i> Retour</a>
                <h2 class="fw-bold mb-3">Devenir Vendeur Pro</h2>
                <p class="text-muted mb-4">Accès illimité à toutes nos fonctionnalités</p>
                
                <div class="price-tag mb-4">
                    <h1 class="display-3 fw-bold text-pink">2 500 F</h1>
                    <p class="text-muted">par mois, tout inclus.</p>
                </div>

                <ul class="list-unstyled text-start d-inline-block mb-5">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Produits illimités</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Mise en avant prioritaire</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Accès au Dashboard vendeur</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Support personnalisé</li>
                </ul>

                <button class="btn btn-pink btn-lg rounded-pill w-100" onclick="document.getElementById('payment-zone').classList.remove('d-none'); this.classList.add('d-none')">
                    S'abonner maintenant
                </button>
            </div>
        </div>
    </div>
</div>

<div id="payment-zone" class="d-none container text-center mt-5 p-4 glass-card col-md-6 mb-5">
    <h4 class="mb-4">Finaliser votre abonnement</h4>
    <p>Envoyez <b>2 500 F</b> via Wave ou Maxit au numéro : <br>
    <b class="fs-4 text-primary">78 711 46 49</b></p>
	
	<?php if ($erreur): ?>
    <div class="alert alert-danger text-center mb-4">
        <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($erreur) ?>
    </div>
    <script>
        // Ouvre automatiquement la zone de paiement si une erreur survient
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('payment-zone').classList.remove('d-none');
        });
    </script>
<?php endif; ?>
    
   <form action="devenir_vendeur.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="montant" value="2500">
    
    <div class="mb-3">
        <label class="form-label text-start d-block">Votre photo de profil (obligatoire) :</label>
        <input type="file" name="photo_profil" class="form-control w-50 mx-auto" accept="image/*" required>
    </div>
	
	<div class="mb-4 text-start">
    <label class="form-label fw-bold">Choisissez vos catégories (Plusieurs choix possibles) :</label>
    <div class="p-3 border rounded bg-light" style="max-height: 250px; overflow-y: auto;">
        
        <?php foreach ($categoriesParGenre as $genre => $liste): ?>
            <h6 class="text-pink mt-3 mb-2 fw-bold text-uppercase border-bottom">
                <i class="bi bi-gender-ambiguous"></i> <?= htmlspecialchars($genre ?: 'Général') ?>
            </h6>
            
            <?php foreach ($liste as $cat): ?>
                <div class="form-check ms-2">
                    <input class="form-check-input" type="checkbox" name="categories[]" value="<?= $cat['idCategorie'] ?>" id="cat<?= $cat['idCategorie'] ?>">
                    <label class="form-check-label" for="cat<?= $cat['idCategorie'] ?>">
                        <?= htmlspecialchars($cat['nomCategorie']) ?>
                    </label>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
        
    </div>
    <small class="text-muted">Vous pouvez sélectionner des catégories dans différents genres.</small>
</div>

    <div class="mb-3">
        <input type="text" name="numero" placeholder="Votre numéro de paiement" class="form-control w-50 mx-auto" required>
    </div>
    
    <button type="submit" class="btn btn-success btn-lg rounded-pill px-5">J'ai payé, valider</button>
   </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>