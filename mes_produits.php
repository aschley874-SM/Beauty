<?php
session_start();
require_once "db.php";

// --- REDIRECTION DES ACHETEURS ---
if (!isset($_SESSION['idUtilisateur']) || $_SESSION['typeCompte'] === 'Acheteur') {
    header("Location: connexion.php"); // Redirige les acheteurs vers l'accueil
    exit();
}
// ---------------------------------

// Reste de ton code (Détermination ID, compteurs, etc.)

$estVendeur = ($_SESSION['typeCompte'] === 'Vendeur');
$estAdmin = ($_SESSION['typeCompte'] === 'Admin');

// Autoriser Vendeur OU Admin en mode vue
if (!$estVendeur && !($estAdmin && isset($_GET['admin_view']))) {
    header("Location: dashboard_vendeur.php");
    exit();
}

// 2. Détermination de l'ID cible
$idVendeur = $estAdmin ? (int)$_GET['admin_view'] : $_SESSION['idUtilisateur'];

// 3. Récupération des produits
$stmt = $pdo->prepare("SELECT p.* FROM produit p 
                       JOIN boutique b ON p.idBoutique = b.idBoutique 
                       WHERE b.idUtilisateur = ?");
$stmt->execute([$idVendeur]);
$produits = $stmt->fetchAll();
// ... après ta requête $produits = $stmt->fetchAll();

// Récupérer tous les IDs des produits affichés
$ids = array_column($produits, 'idProduit');
$imagesParProduit = [];

if (!empty($ids)) {
    // Transformer le tableau d'IDs en chaîne pour la requête SQL
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmtImg = $pdo->prepare("SELECT idProduit, image FROM image_produit WHERE idProduit IN ($placeholders)");
    $stmtImg->execute($ids);
    
    // Organiser les images par ID de produit
    while ($row = $stmtImg->fetch()) {
        $imagesParProduit[$row['idProduit']][] = $row['image'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Produits - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .product-card{
    position:relative;
    overflow:hidden;
    border-radius:25px;
    height:360px;
    border:none;
    background:transparent;
    transition:.35s;
}

.product-card:hover{
    transform:translateY(-8px) scale(1.02);
    box-shadow:0 15px 35px rgba(0,0,0,.3);
}

.product-img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:25px;
}

.product-overlay{
    position:absolute;
    inset:0;
    display:flex;
    align-items:flex-end;
    padding:20px;
    background:linear-gradient(
        to top,
        rgba(0,0,0,.75) 5%,
        rgba(0,0,0,.35) 45%,
        rgba(0,0,0,0) 100%
    );
}

.product-info{
    width:100%;
    color:white;
}

.product-info h5{
    font-weight:700;
    margin-bottom:5px;
}

.product-price{
    color:#FFD54F;
    font-size:1.2rem;
    font-weight:bold;
    margin-bottom:15px;
}

.btn-pink{
    background:#FF6B9D;
    color:white;
    border:none;
}

.btn-pink:hover{
    background:#ff4f8a;
    color:white;
}
		@media (max-width: 992px) {
        /* Sur tablette : 2 produits par ligne */
        .col-md-4 { flex: 0 0 50%; max-width: 50%; }
        .glass-card { padding: 30px; }
    }

    @media (max-width: 576px) {
        /* Sur mobile : 1 produit par ligne (largeur totale) */
        .col-md-4 { flex: 0 0 100%; max-width: 100%; }
        .glass-card { padding: 20px; border-radius: 20px; }
        .product-img { height: 180px; } /* On réduit un peu la hauteur de l'image sur mobile */
    }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="glass-card">
        <?php 
        $backUrl = $estAdmin ? "dashboard_vendeur.php?admin_view=" . $idVendeur : "dashboard_vendeur.php";
        ?>
        <a href="<?= $backUrl ?>" class="btn btn-outline-secondary mb-3 rounded-pill">
            <i class="bi bi-arrow-left"></i> Retour au Dashboard
        </a>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Mes Produits <?= $estAdmin ? '<small class="text-muted fs-6">(Mode Audit)</small>' : '' ?></h2>
            
            <?php if ($estVendeur): ?>
                <a href="ajouter_produit.php" class="btn btn-pink rounded-pill">
                    <i class="bi bi-plus-lg"></i> Ajouter un produit
                </a>
            <?php endif; ?>
        </div>

<div class="row g-4">

<?php foreach($produits as $p): ?>

<div class="col-md-4 col-sm-6">

    <div class="product-card">

        <img src="<?= htmlspecialchars($p['imagePrincipale'] ?? ($imagesParProduit[$p['idProduit']][0] ?? 'images/default.jpg')) ?>"
             class="product-img">

        <div class="product-overlay">

            <div class="product-info">

                <h5><?= htmlspecialchars($p['nomProduit']) ?></h5>

                <div class="product-price">
                    <?= number_format($p['prix'],0,',',' ') ?> F CFA
                </div>

                <?php if (!empty($imagesParProduit[$p['idProduit']])): ?>
                    <div class="d-flex gap-1 mb-3">
                        <?php foreach($imagesParProduit[$p['idProduit']] as $img): ?>
                            <img src="<?= htmlspecialchars($img) ?>"
                                 width="38"
                                 height="38"
                                 class="rounded-circle border border-white"
                                 style="object-fit:cover;">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="d-grid gap-2">

                    <a href="edit_produit.php?id=<?= $p['idProduit'] ?>"
                       class="btn btn-pink rounded-pill">
                        <i class="bi bi-pencil-square"></i>
                        Modifier
                    </a>

                    <a href="action_produit.php?action=supprimer&id=<?= $p['idProduit'] ?>"
                       class="btn btn-outline-light rounded-pill"
                       onclick="return confirm('Supprimer ce produit ?');">
                        <i class="bi bi-trash"></i>
                        Supprimer
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php endforeach; ?>

</div> <!-- fin row -->
</div> <!-- fin glass-card -->
</div> <!-- fin container -->
</body>
</html>