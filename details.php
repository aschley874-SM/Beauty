<?php
session_start();
require_once "db.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Récupération des paramètres
$idProduit = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$source = isset($_GET['source']) ? $_GET['source'] : '';
$idUser = $_SESSION['idUtilisateur'] ?? null;

// 2. Requête produit + boutique
// On utilise b.idBoutique pour faire la liaison entre le produit et la boutique
$stmt = $pdo->prepare("SELECT p.*, b.nomBoutique, b.logo, b.idUtilisateur as idVendeur 
                       FROM produit p 
                       JOIN boutique b ON p.idBoutique = b.idBoutique 
                       WHERE p.idProduit = ?");
$stmt->execute([$idProduit]);
$p = $stmt->fetch();

if (!$p) { die("Produit introuvable."); }

// 3. Récupération des produits similaires
$stmtSimilaires = $pdo->prepare("SELECT idProduit, nomProduit, prix, imagePrincipale 
                                 FROM produit 
                                 WHERE idCategorie = ? AND idProduit != ? 
                                 ORDER BY RAND() LIMIT 3");
$stmtSimilaires->execute([$p['idCategorie'], $idProduit]);
$similaires = $stmtSimilaires->fetchAll();

// 4. Récupération des images additionnelles
$stmtImg = $pdo->prepare("SELECT image FROM image_produit WHERE idProduit = ?");
$stmtImg->execute([$idProduit]);
$images = $stmtImg->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($p['nomProduit']) ?> - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Glassmorphism */
        .glass-card { 
            background: rgba(255, 255, 255, 0.3); 
            backdrop-filter: blur(15px); 
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 30px; 
            padding: 40px; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.1); 
        }

        @media (max-width: 768px) {
            .glass-card { padding: 20px; }
            h2 { font-size: 1.5rem; }
        }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10 glass-card">
            <div class="row align-items-center">
                
                <div class="col-md-6">
    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner rounded-4">
            <div class="carousel-item active">
                <img src="<?= htmlspecialchars($p['imagePrincipale']) ?>" class="d-block w-100" style="height: 320px; object-fit: cover;">
            </div>
            <?php foreach ($images as $img): ?>
                <div class="carousel-item">
                    <img src="<?= htmlspecialchars($img['image']) ?>" class="d-block w-100" style="height: 320px; object-fit: cover;">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

                <div class="col-md-6 mt-4 mt-md-0 d-flex flex-column align-items-center text-center">
    
   <?php if ($source !== 'boutique'): ?>
    <div class="d-flex align-items-center mb-4">
        <img src="<?= htmlspecialchars($p['logo']) ?>" class="rounded-circle border" width="90" height="90" style="object-fit:cover;">
        <span class="ms-3 fw-bold text-white"><?= htmlspecialchars($p['nomBoutique']) ?></span>
    </div>
<?php endif; ?>

    <h2 class="fw-bold text-white"><?= htmlspecialchars($p['nomProduit']) ?></h2>
    <p class="fs-3 fw-bold" style="color: #FF6B9D;"><?= number_format($p['prix'], 0, ',', ' ') ?> F CFA</p>
    <p class="text-white-50 w-75"><?= nl2br(htmlspecialchars($p['description'])) ?></p>

    <div class="d-flex gap-3 mt-4 justify-content-center w-100">
        <a href="<?= $idUser ? 'commander.php?id='.$p['idProduit'] : 'connexion.php' ?>" 
           class="btn btn-dark btn-lg rounded-pill px-5">
           <i class="bi bi-cart-check"></i> Commander
        </a>
       <button class="btn btn-outline-light btn-lg rounded-circle"
        onclick="checkAuth(<?= $p['idProduit'] ?>)">
    <i class="bi bi-heart"></i>
</button>
    </div>

    <div class="mt-4">
        <a href="javascript:history.back()" class="text-white text-decoration-none opacity-75">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>
            </div>

            <?php if (!empty($similaires)): ?>
                <hr class="my-5 border-white">
                <h4 class="fw-bold mb-4 text-white text-center">Vous aimerez aussi</h4>
                <div class="row">
                    <?php foreach ($similaires as $s): ?>
                        <div class="col-4">
                            <div class="card bg-transparent border-white text-white rounded-4 h-100">
                                <img src="<?= htmlspecialchars($s['imagePrincipale']) ?>" class="card-img-top rounded-top-4" style="height: 100px; object-fit: cover;">
                                <div class="card-body p-2 text-center">
                                    <p class="small fw-bold m-0"><?= htmlspecialchars($s['nomProduit']) ?></p>
                                    <a href="details.php?id=<?= $s['idProduit'] ?>" class="btn btn-sm btn-light rounded-pill mt-2">Voir</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function checkAuth(idProduit) {
    console.log(idProduit);

    const estConnecte = <?= isset($_SESSION['idUtilisateur']) ? 'true' : 'false' ?>;

    if (!estConnecte) {
        alert("Connectez-vous pour ajouter aux favoris.");
        window.location.href = "connexion.php";
    } else {
        window.location.href = "favoris.php?action=ajouter&id_produit=" + idProduit;
    }
}
</script>
</body>
</html>