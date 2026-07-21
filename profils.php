<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "db.php";

$vendeurs = [];
$idCat = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($idCat > 0) {
    // On récupère aussi le genre ici pour l'utiliser dans ton HTML si besoin
   // Requête simplifiée et fonctionnelle
$stmt = $pdo->prepare("
    SELECT u.*, c.nomCategorie, c.imageFond, c.couleurTheme, c.genre 
    FROM utilisateur u 
    JOIN vendeur_categorie vc ON u.idUtilisateur = vc.idUtilisateur
    JOIN categorie c ON vc.idCategorie = c.idCategorie 
    WHERE c.idCategorie = ? 
    AND u.typeCompte = 'Vendeur' 
    AND u.statutCompte = 'Actif'
");
$stmt->execute([$idCat]);
$vendeurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Sécurisation : Vérifie si le fichier image existe bien dans ton dossier images/
$imageFond = (!empty($vendeurs) && !empty($vendeurs[0]['imageFond'])) 
             ? $vendeurs[0]['imageFond'] 
             : '7.PNG';
// Récupère la couleur de la catégorie (ou un rose par défaut)
$couleurTheme = !empty($vendeurs) ? ($vendeurs[0]['couleurTheme'] ?? '#FF6B9D') : '#FF6B9D';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vendeurs — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* Amélioration du conteneur principal */
    .container { padding-top: 50px; }

    .vendeur-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 30px;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        height: 100%; /* Important pour aligner les boutons */
    }
    .vendeur-card:hover { transform: translateY(-10px); }

    .photo-rond {
        width: 130px; height: 130px; border-radius: 50%; 
        object-fit: cover; border: 5px solid #FF6B9D; 
        margin-bottom: 20px;
    }

    .btn-boutique {
        color: white; border-radius: 50px; padding: 10px 25px; 
        text-decoration: none; display: inline-block; 
        margin-top: 15px; font-weight: 600;
        transition: 0.3s;
    }
    .btn-boutique:hover { filter: brightness(1.1); transform: scale(1.05); color: white; }

    /* Correction titre */
    .titre-page {
        color: white; 
        text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
        margin-bottom: 3rem;
    }
	/* --- Media Queries pour la responsivité mobile --- */
    @media (max-width: 768px) {
        .container { 
            padding-top: 20px; 
            padding-left: 15px;
            padding-right: 15px;
        }
        
        .vendeur-card {
            padding: 20px 15px;
            border-radius: 20px;
        }

        .photo-rond {
            width: 100px; 
            height: 100px; 
            border-width: 3px;
            margin-bottom: 15px;
        }

        .titre-page {
            font-size: 1.75rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .btn-boutique {
            padding: 8px 20px;
            font-size: 0.9rem;
        }
    }
</style>
</head>
<body style="background: url('images/<?= htmlspecialchars($imageFond) ?>') no-repeat center center fixed; 
             background-size: cover; 
             min-height: 100vh; 
             margin: 0; 
             font-family: 'Plus Jakarta Sans', sans-serif;" 
      class="p-5">

<div class="container">
    <a href="javascript:history.back()" 
       class="btn btn-outline-light position-fixed top-0 start-0 m-3 shadow-sm rounded-pill" 
       style="z-index: 1000; background: rgba(0,0,0,0.2);">
       <i class="bi bi-arrow-left"></i> Retour
    </a>

    <?php if (empty($vendeurs)): ?>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card border-0 shadow-lg p-5 text-center" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-radius: 30px; max-width: 600px; width: 100%;">
        <div class="mb-3">
            <i class="bi bi-exclamation-circle text-warning" style="font-size: 3.5rem;"></i>
        </div>
        <h3 class="fw-bold mb-3" style="color: #e83e8c;">Aucun expert trouvé pour cette catégorie.</h3>
        <p class="text-secondary mb-4">Revenez un peu plus tard ou explorez d'autres catégories disponibles.</p>
        
    </div>
</div>
    <?php else: ?>
        <h2 class="text-center titre-page fw-bold">
            Nos experts en <?= htmlspecialchars($vendeurs[0]['nomCategorie']) ?> 
            <small class="text-white-50">(Collection <?= htmlspecialchars($vendeurs[0]['genre']) ?>)</small>
        </h2>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 justify-content-center">
            <?php foreach($vendeurs as $vendeur): ?>
            <div class="col">
                <div class="vendeur-card">
                    <img src="<?= htmlspecialchars($vendeur['photoProfil'] ?? 'images/default.jpg') ?>" class="photo-rond" alt="Photo">
                    <h5 class="fw-bold mb-3"><?= htmlspecialchars($vendeur['prenom'] . ' ' . $vendeur['nom']) ?></h5>
                    <a href="boutique.php?id=<?= $vendeur['idUtilisateur'] ?>" class="btn-boutique" style="background-color: <?= $couleurTheme ?> !important;">
                        Voir ma boutique
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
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