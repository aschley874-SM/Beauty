<?php
session_start();
require_once "db.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Correction : On récupère le type de compte de manière sécurisée
$typeCompte = $_SESSION['typeCompte'] ?? 'Invite'; 

// Détermination de l'ID du vendeur
$idVendeur = isset($_GET['id']) ? (int)$_GET['id'] : ($_SESSION['idUtilisateur'] ?? 0);

if ($typeCompte === 'Admin' && isset($_GET['admin_view'])) {
    $idVendeur = (int)$_GET['admin_view'];
} else {
    // Si pas admin_view, on utilise l'ID passé en GET ou l'ID de session si connecté
    $idVendeur = isset($_GET['id']) ? (int)$_GET['id'] : ($_SESSION['idUtilisateur'] ?? 0);
}

$vendeur = null;
$produits = [];
$nombreProduits = 0;
$erreur = "";
$estProprietaire = false;
$messageVendeur = "";

if ($idVendeur > 0) {
    $stmt = $pdo->prepare("
SELECT u.*, b.*, u.idUtilisateur as user_id
    FROM utilisateur u
    LEFT JOIN boutique b ON u.idUtilisateur = b.idUtilisateur
    WHERE u.idUtilisateur = ?
    AND u.typeCompte='Vendeur'
");
$stmt->execute([$idVendeur]);
$vendeur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($vendeur) {
        // Vérification de la propriété
        $idUtilisateurConnecte = $_SESSION['idUtilisateur'] ?? 0;
        $estProprietaire = ($idUtilisateurConnecte > 0 && (int)$idUtilisateurConnecte === (int)$vendeur['user_id']);
        
        if (!empty($vendeur['idBoutique'])) {
            // Récupération des produits
            $stmtProd = $pdo->prepare("SELECT p.*, c.nomCategorie FROM produit p LEFT JOIN categorie c ON p.idCategorie = c.idCategorie WHERE p.idBoutique = ?");
            $stmtProd->execute([$vendeur['idBoutique']]);
            $produits = $stmtProd->fetchAll(PDO::FETCH_ASSOC);
            $nombreProduits = count($produits);

            // Annonce
            $stmtAnnonce = $pdo->prepare("SELECT message FROM annonce_boutique WHERE idBoutique = ? AND date_fin > NOW() ORDER BY date_fin DESC LIMIT 1");
            $stmtAnnonce->execute([$vendeur['idBoutique']]);
            $annonce = $stmtAnnonce->fetch(PDO::FETCH_ASSOC);
            $messageVendeur = $annonce['message'] ?? "";
        }
    } else {
        $erreur = "Le vendeur ou la boutique est introuvable.";
    }
} else {
    $erreur = "Lien de boutique invalide.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vendeur['nomBoutique'] ?? 'Boutique') ?> — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <style>
        :root { --primary-pink: #FF6B9D; --glass: rgba(255, 255, 255, 0.15); }
        
        body { 
            background: url('<?= htmlspecialchars($vendeur['imageCouverture'] ?? 'images/9 (2).PNG') ?>') no-repeat center center fixed; 
            background-size: cover; 
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .header-boutique { min-height: 70vh; display: flex; flex-direction: column; align-items: center; justify-content: center; }

       /* Modifiez votre classe .profile-info pour ajouter du padding en bas */
.profile-info {
    padding-bottom: 80px; /* Cela crée de l'espace pour que les icônes ne soient pas cachées */
}

/* Vous pouvez aussi réduire légèrement le décalage si nécessaire */
.glass-container { 
    background: var(--glass);
    backdrop-filter: blur(20px); 
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 30px 30px 0 0; 
    padding: 40px;
    margin-top: 0px; /* Réduit de -50px à -20px pour moins recouvrir */
    position: relative; /* Important pour la gestion des couches */
    z-index: 1;
}

        /* Carte produit */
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
    height:100%;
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
/* Ajout optionnel pour un effet visuel au survol */
.mt-3 a:hover {
    transform: scale(1.2);
    transition: transform 0.2s;
    text-decoration: none;
}
h3{color:black;}
.social-section {
    margin-top: -60px; /* Cela va faire remonter les icônes sur le haut du conteneur blanc */
    position: relative;
    z-index: 10; /* Assure qu'elles restent au-dessus du blanc */
    background: rgba(0,0,0,0.2); /* Optionnel : un léger fond pour la lisibilité */
    padding: 10px 20px;
    border-radius: 20px;
    display: inline-block;
}
    
    @media (max-width: 576px) { .header-boutique { min-height: 50vh; } }
</style>
</head>
<body>

<?php if (!$vendeur): ?>
    <div class="container d-flex align-items-center justify-content-center min-vh-100"><p><?= $erreur ?></p></div>
<?php else: ?>
    <div class="header-boutique text-center">
        <div class="overlay"></div>
        <?php if ($estProprietaire): ?>
    <div class="position-absolute top-0 end-0 m-3 d-flex gap-2">
        
        <button type="button" class="btn btn-dark rounded-pill" data-bs-toggle="modal" data-bs-target="#annonceModal">
            <i class="bi bi-megaphone"></i> Annonce
        </button>

        <a href="edit_boutique.php?id=<?= $vendeur['idBoutique'] ?>" 
           class="btn rounded-pill" 
           style="background-color: var(--primary-pink); color: white; border: none;">
            <i class="bi bi-pencil-square"></i> Modifier
        </a>
        
    </div>
<?php endif; ?>
       <div class="profile-info text-center">
    <div class="profile-img-container">
        <img src="<?= htmlspecialchars($vendeur['logo'] ?? 'images/12.PNG') ?>" 
             class="rounded-circle border border-4 border-white shadow" 
             width="120" height="120" style="object-fit:cover;">
    </div>
    
    <h1 class="fw-bold mt-3"><?= htmlspecialchars($vendeur['nomBoutique'] ?? 'Ma Boutique') ?></h1>
    <p class="px-3"><?= htmlspecialchars($vendeur['description'] ?? 'Découvrez nos produits.') ?></p>
    
    <div class="d-flex flex-wrap justify-content-center gap-3 my-3 small opacity-75">
        <?php if(!empty($vendeur['adresse'])): ?><span><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($vendeur['adresse']) ?></span><?php endif; ?>
        <?php if(!empty($vendeur['quartier'])): ?><span><i class="bi bi-pin-map"></i> <?= htmlspecialchars($vendeur['quartier']) ?>, <?= htmlspecialchars($vendeur['ville'] ?? '') ?></span><?php endif; ?>
    </div>

    <div class="mt-3 pt-3 border-top border-white border-opacity-20">
        <p class="small text-white-50 mb-2">Suivez-nous sur nos réseaux</p>
        <div class="d-flex justify-content-center gap-3">
            <?php 
            $reseaux = ['whatsapp' => 'bi-whatsapp', 'facebook' => 'bi-facebook', 'instagram' => 'bi-instagram', 'siteWeb' => 'bi-globe'];
            foreach ($reseaux as $key => $icon):
                $lien = $vendeur[$key] ?? '';
                $aUnLien = !empty(trim($lien));
                $url = $aUnLien ? ($key === 'whatsapp' ? 'https://wa.me/' . preg_replace('/\D/', '', $lien) : htmlspecialchars($lien)) : 'edit_boutique.php?id=' . ($vendeur['idBoutique'] ?? '');
            ?>
                <a href="<?= $url ?>" class="<?= $aUnLien ? 'text-white' : 'text-white-50' ?> mx-2">
                    <i class="bi <?= $icon ?> fs-4"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if (!empty($messageVendeur)): ?>
    <div class="container my-3">
        <div class="alert alert-warning text-center fw-bold shadow-sm rounded-pill" role="alert">
            <i class="bi bi-megaphone-fill"></i> <?= htmlspecialchars($messageVendeur) ?>
        </div>
    </div>
<?php endif; ?>

    <div class="glass-container container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Produits (<?= $nombreProduits ?>)</h3>
            <?php if ($estProprietaire): ?><a href="ajouter_produit.php" class="btn rounded-pill" 
           style="background-color: var(--primary-pink); color: white; border: none;">
            <i class="bi bi-pencil-square"></i>Ajouter</a><?php endif; ?>
        </div>

        <?php if ($nombreProduits > 0): ?>
            <div class="row g-4">
                <?php foreach($produits as $p): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                       <div class="card product-card shadow">
					   <?php if ($estProprietaire): ?>
        <a href="edit_produit.php?id=<?= $p['idProduit'] ?>" 
           class="position-absolute top-0 end-0 m-2 btn btn-light btn-sm rounded-circle shadow-sm"
           style="z-index: 10; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
            <i class="bi bi-pencil-fill" style="color: var(--primary-pink);"></i>
        </a>
    <?php endif; ?>

    <img src="<?= htmlspecialchars($p['imagePrincipale']) ?>"
         class="img-prod"
         alt="<?= htmlspecialchars($p['nomProduit']) ?>">

    <div class="product-overlay">

        <div class="product-info">

            <h6>
                <?= htmlspecialchars($p['nomProduit']) ?>
            </h6>

            <div class="product-price">
                <?= number_format($p['prix'],0) ?> F CFA
            </div>

            <a href="details.php?id=<?= $p['idProduit'] ?>&source=boutique"
               class="btn btn-product">
                Voir le produit
            </a>

        </div>

    </div>

</div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <p class="text-white opacity-75">Aucun produit pour l'instant.</p>
				<?php if ($estProprietaire): ?><a href="ajouter_produit.php" class="btn btn-dark">Ajouter un produit</a><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<a href="javascript:history.back()" class="btn btn-dark shadow-sm rounded-circle position-fixed" 
   style="bottom: 20px; left: 20px; z-index: 1000; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
    <i class="bi bi-arrow-left fs-4"></i>
</a>
<?php if ($estProprietaire): ?>
<div class="modal fade" id="annonceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="traitement_annonce.php" method="POST">
        <input type="hidden" name="idBoutique" value="<?= $vendeur['idBoutique'] ?>">
        <div class="modal-header">
            <h5 class="modal-title">Publier une annonce flash</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <textarea name="message" class="form-control" required maxlength="150" placeholder="Ex: -20% sur tout le magasin aujourd'hui !"></textarea>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn text-white" style="background-color: var(--primary-pink);">Publier</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>