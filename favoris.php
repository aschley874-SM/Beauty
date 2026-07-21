<?php
session_start();
require_once "db.php";

// Vérifier si connecté
if (!isset($_SESSION['idUtilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// --- TRAITEMENT AJOUT FAVORIS ---
if (isset($_GET['action']) && $_GET['action'] == 'ajouter' && !empty($_GET['id_produit'])) {
    $idProduit = (int)$_GET['id_produit'];
    $idUtilisateur = $_SESSION['idUtilisateur'];

    try {
        // Insertion sécurisée
        $stmtAdd = $pdo->prepare("INSERT IGNORE INTO favori (idUtilisateur, idProduit) VALUES (?, ?)");
        $stmtAdd->execute([$idUtilisateur, $idProduit]);
    } catch (PDOException $e) {
        // En cas d'erreur SQL, on affiche le message pour comprendre pourquoi ça bloque
        die("Erreur SQL : " . $e->getMessage());
    }

    // On recharge la page pour nettoyer l'URL
    header("Location: favoris.php");
    exit();
}

// Récupérer les favoris avec jointure sur produit
$stmt = $pdo->prepare("
    SELECT f.idFavori, p.idProduit, p.nomProduit, p.prix, p.imagePrincipale 
    FROM favori f 
    JOIN produit p ON f.idProduit = p.idProduit 
    WHERE f.idUtilisateur = ?
");
$stmt->execute([$_SESSION['idUtilisateur']]);
$favoris = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Favoris - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: url('images/7.PNG') fixed center/cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
       .product-card{
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    border: none !important;
    background: transparent !important;
    height: 330px;
    cursor: pointer;
    transition: .35s;
}

.product-card:hover{
    transform: translateY(-8px) scale(1.02);
}

/* Image */
.img-prod{
    width:100%;
    height:330px;
    object-fit:cover;
    border-radius:20px;
}

.product-overlay{
    position:absolute;
    inset:0;
    display:flex;
    align-items:flex-end;
    padding:18px;

    background:linear-gradient(
        to top,
        rgba(0,0,0,.55) 0%,
        rgba(0,0,0,.35) 30%,
        rgba(0,0,0,.12) 60%,
        rgba(0,0,0,0) 100%
    );
}

/* Informations */
.product-info{
    width:100%;
    color:#fff;
}

.product-info h6{
    margin:0;
    font-weight:700;
    font-size:1rem;
    color:#fff;
    text-shadow:0 2px 6px rgba(0,0,0,.8);
}

.product-price{
    color:#FFD54F;
    font-size:1.1rem;
    font-weight:bold;
    margin:6px 0 12px;
    text-shadow:0 2px 6px rgba(0,0,0,.8);
}

        .btn-product{
    background:#FF6B9D;
    color:white;
    border:none;
    border-radius:30px;
    width:100%;
    font-weight:600;
}

.btn-product:hover{
    background:#ff4f8a;
    color:white;
}
		/* --- RESPONSIVE DESIGN (Media Queries) --- */

/* 1. Tablettes : On ajuste la taille des colonnes et marges */
@media (max-width: 992px) {
    .glass-card {
        padding: 25px; /* Réduit l'espace interne pour laisser plus de place au contenu */
    }
    .col-md-3 {
        flex: 0 0 50%; /* Affiche 2 produits par ligne sur tablette */
        max-width: 50%;
    }
}

/* 2. Mobiles : On passe en affichage pleine largeur */
@media (max-width: 576px) {
    .container {
        padding-left: 10px !important;
        padding-right: 10px !important;
    }
    .glass-card {
        padding: 15px; /* Très épuré pour le mobile */
        border-radius: 20px;
    }
    .col-md-3 {
        flex: 0 0 100%; /* Affiche 1 produit par ligne sur mobile */
        max-width: 100%;
    }
    .d-flex.justify-content-between {
        flex-direction: column; /* Empile le titre et le bouton Retour */
        text-align: center;
        gap: 15px;
    }
    .btn-action {
        width: 100%; /* Boutons pleine largeur pour faciliter le clic au pouce */
    }
}
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="bi bi-heart-fill text-danger"></i> Mes Favoris</h2>
                <a href="profil.php" class="btn btn-outline-dark rounded-pill"><i class="bi bi-arrow-left"></i> Retour</a>
            </div>

            <?php if (empty($favoris)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-heart fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Aucun produit dans vos favoris pour le moment.</p>
                    <a href="tous_oeuvres.php" class="btn btn-primary rounded-pill px-4">Découvrir nos produits</a>
                </div>
            <?php else: ?>
          <div class="row g-4">
         <?php foreach($favoris as $fav): ?>
         <div class="col-md-3 col-sm-6">
    <div class="product-card">

       <img src="<?= htmlspecialchars($fav['imagePrincipale']) ?>"
     class="img-prod"
     alt="<?= htmlspecialchars($fav['nomProduit']) ?>">

        <div class="product-overlay">
            <div class="product-info">

                <h6><?= htmlspecialchars($fav['nomProduit']) ?></h6>

                <div class="product-price">
                    <?= number_format($fav['prix'],0) ?> F CFA
                </div>

                <div class="d-grid gap-2">
                    <a href="commander.php?id=<?= $fav['idProduit'] ?>"
                       class="btn btn-product">
                        Commander
                    </a>

                    <a href="supprimer_favori.php?id=<?= $fav['idFavori'] ?>"
                       class="btn btn-outline-light rounded-pill">
                        Retirer
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
    <?php endforeach; ?>
</div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>