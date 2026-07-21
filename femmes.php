<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// C'est cette ligne qu'il te manquait :
require_once "db.php"; 

$catsFemme = $pdo->query("SELECT * FROM categorie WHERE genre = 'Femme'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélection Femme — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-pink: #FF6B9D; }
        body { background-color: #FFDEE9; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .content-card { 
            background: white; 
            border-radius: 40px; 
            padding: 50px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        }
        
        .img-femme { 
            border-radius: 30px; 
            width: 100%; 
            height: auto; 
        }

        .btn-cat {
            display: block;
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 20px;
            border: 2px solid var(--primary-pink);
            background: white;
            color: var(--primary-pink);
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-cat:hover { background: var(--primary-pink); color: white; }
		.btn-outline-pink {
    border: 2px solid #FF6B9D !important;
    color: #FF6B9D !important;
    background: white !important;
}
.btn-outline-pink:hover {
    background: #FF6B9D !important;
    color: white !important;
}
.btn-close:focus {
        box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25); /* Un halo rose au clic */
    }
    
    /* Optionnel : changer la couleur de la croix si tu veux qu'elle soit rose par défaut */
    .btn-close {
        filter: invert(55%) sepia(45%) saturate(1450%) hue-rotate(300deg) brightness(100%) contrast(105%);
    }

        @media (max-width: 768px) {
            .content-card { padding: 25px; }
            .img-femme { margin-bottom: 30px; }
        }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="content-card">
        <div class="row align-items-center">
            
            <!-- PHOTO A GAUCHE -->
            <div class="col-md-6 text-center">
                <img src="images/2(0).PNG" class="img-femme" alt="True Beauty Femme">
            </div>
            
            <!-- BOUTONS DE SELECTION A DROITE -->
            <div class="col-md-6 ps-md-5">
                <h2 class="fw-bold mb-4" style="color: var(--primary-pink);">Section Femme</h2>
               <?php foreach ($catsFemme as $cat): ?>
              <a href="<?= $cat['idCategorie'] ?>" class="btn-cat">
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
<div class="modal fade" id="choiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 40px; border: none; padding: 10px;">
      
      <div class="modal-header border-0 pb-0">
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body text-center pb-4 pt-0">
        <h4 class="fw-bold mb-4" style="color: var(--primary-pink);">Que souhaitez-vous voir ?</h4>
        
        <div class="d-grid gap-3">
            <a href="#" id="linkProfiles" class="btn py-3 fw-bold" style="border-radius: 20px; border: 2px solid var(--primary-pink); color: var(--primary-pink); background: white;">
                <i class="bi bi-people"></i> Voir les profils et vendeurs
            </a>
            <a href="#" id="linkProducts" class="btn py-3 fw-bold" style="border-radius: 20px; background-color: var(--primary-pink); border: none; color: white;">
                <i class="bi bi-bag"></i> Voir uniquement les produits
            </a>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.btn-cat').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Maintenant, catId contiendra juste "1", "2", etc.
        const catId = this.getAttribute('href'); 
        
        // Construction des liens propres
        document.getElementById('linkProfiles').href = 'profils.php?id=' + catId;
        document.getElementById('linkProducts').href = 'produits.php?id=' + catId;
        
        // Affichage du modal
        new bootstrap.Modal(document.getElementById('choiceModal')).show();
    });
});
</script>
</body>
</html>