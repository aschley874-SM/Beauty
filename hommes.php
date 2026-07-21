<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// C'est cette ligne qu'il te manquait ici aussi :
require_once "db.php"; 

$catsHomme = $pdo->query("SELECT * FROM categorie WHERE genre = 'Homme'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Section Homme — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { 
            --primary-blue: #00b4d8; 
            --soft-pink: #FFDEE9; 
        }
        body { background-color: var(--soft-pink); font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .content-card { background: white; border-radius: 40px; padding: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .img-homme { border-radius: 30px; width: 100%; height: auto; }

        .btn-cat-homme {
            display: block; width: 100%; padding: 15px; margin-bottom: 15px;
            border-radius: 20px; border: 2px solid var(--primary-blue);
            background: white; color: var(--primary-blue);
            font-weight: 600; text-decoration: none; transition: 0.3s;
        }
        .btn-cat-homme:hover { background: var(--primary-blue); color: white; }
		/* Pour la section Homme (Bleu) */
.btn-close {
    filter: invert(60%) sepia(85%) saturate(2500%) hue-rotate(150deg) brightness(95%) contrast(100%);
}
        
        /* Style Modal Homme */
        .btn-outline-blue { border: 2px solid var(--primary-blue) !important; color: var(--primary-blue) !important; background: white !important; }
        .btn-outline-blue:hover { background: var(--primary-blue) !important; color: white !important; }

        @media (max-width: 768px) { .content-card { padding: 25px; } .img-homme { margin-bottom: 30px; } }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="content-card">
        <div class="row align-items-center">
            <div class="col-md-6 text-center">
                <img src="images/5.PNG" class="img-homme" alt="True Beauty Homme">
            </div>
<div class="col-md-6 ps-md-5">
<h2 class="fw-bold mb-4" style="color: var(--primary-blue);">Section Homme</h2>
<?php foreach ($catsHomme as $cat): ?>
    <a href="<?= $cat['idCategorie'] ?>" class="btn-cat-homme">
        <i class="bi <?= $cat['iconClass'] ?>"></i> <?= htmlspecialchars($cat['nomCategorie']) ?>
    </a>
<?php endforeach; ?>

    <div class="mt-4">
        <a href="javascript:history.back()" class="text-secondary text-decoration-none">
            <i class="bi bi-arrow-left"></i> Revenir en arrière
        </a>
    </div>
</div>
        </div>
    </div>
</div>

<div class="modal fade" id="choiceModalHomme" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 40px; border: none; padding: 20px;">
	<div class="modal-header border-0">
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>
      <div class="modal-body text-center p-4">
        <h4 class="fw-bold mb-4" style="color: var(--primary-blue);">Que souhaitez-vous voir ?</h4>
        <div class="d-grid gap-3">
            <a href="#" id="linkProfiles" class="btn btn-outline-blue py-3 fw-bold" style="border-radius: 20px;">
                <i class="bi bi-people"></i> Voir les profils et vendeurs
            </a>
            <a href="#" id="linkProducts" class="btn btn-primary py-3 fw-bold" style="border-radius: 20px; background-color: var(--primary-blue); border: none;">
                <i class="bi bi-bag"></i> Voir uniquement les produits
            </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.btn-cat-homme').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Récupère l'ID (ex: "6")
        const catId = this.getAttribute('href'); 
        
        // Construit l'URL avec uniquement l'ID
        document.getElementById('linkProfiles').href = 'profils.php?id=' + catId;
        document.getElementById('linkProducts').href = 'produits.php?id=' + catId;
        
        // Affiche le modal
        new bootstrap.Modal(document.getElementById('choiceModalHomme')).show();
    });
});
</script>
</body>
</html>