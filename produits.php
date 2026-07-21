<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "db.php";

$idCat = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Récupérer les produits
$stmt = $pdo->prepare("SELECT * FROM produit WHERE idCategorie = ? AND statut = 'Disponible'");
$stmt->execute([$idCat]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Récupérer le nom de la catégorie pour le titre (optionnel mais propre)
$nomCategorie = "cette catégorie";
$stmtCat = $pdo->prepare("SELECT nomCategorie FROM categorie WHERE idCategorie = ?");
$stmtCat->execute([$idCat]);
$cat = $stmtCat->fetch(PDO::FETCH_ASSOC);
if ($cat) { $nomCategorie = $cat['nomCategorie']; }
$stmtCat = $pdo->prepare("SELECT nomCategorie, imageFond FROM categorie WHERE idCategorie = ?");
$stmtCat->execute([$idCat]);
$cat = $stmtCat->fetch(PDO::FETCH_ASSOC);
$imageFond = $cat['imageFond'] ?? '8 (2).PNG'; // Image par défaut si rien trouvé
// 2. Récupérer le nom de la catégorie, l'image, le logo et la phrase
$stmtCat = $pdo->prepare("SELECT nomCategorie, imageFond, logoCategorie, phraseDescription FROM categorie WHERE idCategorie = ?");
$stmtCat->execute([$idCat]);
$cat = $stmtCat->fetch(PDO::FETCH_ASSOC);

$nomCategorie = $cat['nomCategorie'] ?? 'Catégorie';
$imageFond = $cat['imageFond'] ?? '8 (2).PNG';
$logoCategorie = $cat['logoCategorie'] ?? '4.PNG'; // Ton logo dynamique
$phraseDescription = $cat['phraseDescription'] ?? 'Bienvenue chez True Beauty'; // Ta phrase dynamique
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    body { 
        background-size: cover;
        min-height: 100vh;
        margin: 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

   .product-card{
    position:relative;
    overflow:hidden;
    border:none !important;
    border-radius:20px;
    background:transparent !important;
    height:330px;
    transition:.35s;
}

.product-card:hover{
    transform:translateY(-8px);
}

.product-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:20px;
    padding:0 !important;
}

/* Dégradé léger */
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

.product-info{
    width:100%;
    color:white;
}

.product-info h5{
    margin:0;
    font-weight:700;
    color:white;
    text-shadow:0 2px 8px rgba(0,0,0,.5);
}

.product-price{
    color:#FFD54F;
    font-size:1.15rem;
    font-weight:bold;
    margin:6px 0 12px;
    text-shadow:0 2px 8px rgba(0,0,0,.5);
}

.btn-product{
    width:100%;
    border:none;
    border-radius:30px;
    background:#FF6B9D;
    color:white;
    font-weight:600;
}

.btn-product:hover{
    background:#ff4f8a;
    color:white;
}
   .text-center h3 {
        color: #FF6B9D !important; /* Rose pour bien ressortir */
        font-weight: bold;
   }
    .btn-outline-pink { 
        border: 2px solid #FF6B9D; 
        color: #FF6B9D; 
        transition: 0.3s;
    }
    .btn-outline-pink:hover { background: #FF6B9D; color: white; }
	#backToTop:hover {
    background-color: #e65a8a !important; /* Une version un peu plus foncée de ton rose */
    transform: scale(1.1);
    transition: 0.3s;
}

    /* Media Queries pour garder la grille propre */
    @media (max-width: 992px) { .col-md-3 { flex: 0 0 50%; max-width: 50%; } }
    @media (max-width: 576px) { .col-md-3 { flex: 0 0 100%; max-width: 100%; } }
</style>
</head>
<body class="p-5" style="background: url('images/<?= htmlspecialchars($imageFond) ?>') no-repeat center center fixed; background-size: cover;">
<?php include "sidebar.php"; ?> <div class="container">
<div class="container">
    <div class="row mb-5" style="margin-top: 20px;">
        <div class="col-md-8"></div> 
        <div class="col-md-4 text-center">
            <img src="images/<?= htmlspecialchars($logoCategorie) ?>" class="rounded-circle border border-4 border-white shadow-lg mb-3" width="150" height="150" style="object-fit:cover;">
            <h2 class="text-white fw-bold display-6"><?= htmlspecialchars($nomCategorie) ?></h2>
            <p class="text-white fs-5"><?= htmlspecialchars($phraseDescription) ?></p>
        </div>
    </div>

    <div class="row g-4">
    <?php if (!empty($produits)): ?>
        <?php foreach($produits as $prod): ?>
        <div class="col-md-3">
            <div class="card product-card shadow">
                <img src="<?= htmlspecialchars($prod['imagePrincipale'] ?? 'images/10.PNG') ?>"
                     alt="<?= htmlspecialchars($prod['nomProduit']) ?>">

                <div class="product-overlay">
                    <div class="product-info">
                        <h5><?= htmlspecialchars($prod['nomProduit']) ?></h5>
                        <div class="product-price">
                            <?= number_format($prod['prix'], 0) ?> F CFA
                        </div>
                        <a href="details.php?id=<?= $prod['idProduit'] ?>" class="btn btn-product">
                            Voir détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center mt-5 p-4" style="background: rgba(255, 255, 255, 0.8); border-radius: 30px;">
            <h3 class="text-dark">Aucun produit disponible dans cette catégorie pour le moment.</h3>
            <a href="javascript:history.back()" class="btn btn-outline-dark mt-3">Retourner en arrière</a>
        </div>
    <?php endif; ?>
</div>
</div>
<button id="backToTop" class="btn btn-pink shadow" style="display: none; position: fixed; bottom: 30px; right: 30px; z-index: 9999; border-radius: 50%; width: 50px; height: 50px; background-color: #FF6B9D; color: white;">
    <i class="bi bi-arrow-up"></i>
</button>
<script>
    const backToTopButton = document.getElementById("backToTop");

    // Afficher le bouton après 300px de scroll
    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            backToTopButton.style.display = "block";
        } else {
            backToTopButton.style.display = "none";
        }
    });

    // Action au clic : remonter en haut
    backToTopButton.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
</script>
</body>
</html>