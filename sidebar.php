<?php
// 1. Récupération de l'ID et du genre actuel
$idActuel = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// On récupère le genre de la catégorie actuelle pour filtrer le menu
$genreActuel = 'Femme'; // Par défaut
if ($idActuel > 0) {
    $stmtG = $pdo->prepare("SELECT genre FROM categorie WHERE idCategorie = ?");
    $stmtG->execute([$idActuel]);
    $g = $stmtG->fetch();
    if ($g) $genreActuel = $g['genre'];
}

// 2. Requête propre avec filtrage
$stmt = $pdo->prepare("SELECT idCategorie, nomCategorie, iconClass, logoCategorie FROM categorie WHERE genre = ?");
$stmt->execute([$genreActuel]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Détection du logo (ou valeur par défaut selon le genre)
$logoActuel = ($genreActuel === 'Homme') ? "default_homme.PNG" : "default_femme.PNG";
if ($idActuel > 0) {
    foreach($categories as $cat) {
        if($cat['idCategorie'] == $idActuel && !empty($cat['logoCategorie'])) {
            $logoActuel = $cat['logoCategorie'];
        }
    }
}
?>

<button class="btn btn-light position-fixed top-0 start-0 m-3 shadow" style="z-index: 1000; border-radius: 50px;" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
</button>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div id="sidebar" class="sidebar-custom" style="background-image: url('images/<?= htmlspecialchars($logoActuel) ?>');">
    <div class="d-flex justify-content-between p-3">
        <a href="<?= isset($_SERVER['HTTP_REFERER']) ? 'javascript:history.back()' : 'index.php' ?>" class="btn btn-light rounded-circle shadow" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
            <i class="bi bi-arrow-left"></i>
        </a>

        <div style="background: rgba(0,0,0,0.4); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
            <button class="btn-close btn-close-white" style="margin: 0;" onclick="toggleSidebar()"></button>
        </div>
    </div>
    
    <div class="sidebar-content mt-4">
        <?php foreach ($categories as $cat): ?>
            <a href="produits.php?id=<?= $cat['idCategorie'] ?>" 
               class="sidebar-link <?= ($cat['idCategorie'] == $idActuel) ? 'active' : '' ?>"
               data-genre="<?= $genreActuel ?>">
                <i class="bi <?= htmlspecialchars($cat['iconClass']) ?> me-2"></i> 
                <?= htmlspecialchars($cat['nomCategorie']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .sidebar-custom { 
        height: 100%; 
        width: 0; 
        position: fixed; 
        z-index: 9999; 
        top: 0; 
        left: 0; 
        background-size: cover; 
        background-position: center; 
        transition: 0.5s;
        overflow: hidden; /* CRUCIAL : empêche le contenu de déborder quand width est 0 */
        visibility: hidden; /* Cache physiquement les icônes */
    }

    .sidebar-custom.open { /* Classe à ajouter via JS */
        visibility: visible;
    }

    .sidebar-link { 
        padding: 15px 25px; 
        color: #fff; 
        display: block; 
        font-weight: bold;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.8); 
        text-decoration: none; 
        border-left: 4px solid transparent;
        white-space: nowrap; /* Empêche le texte de se couper bizarrement */
    }

    .sidebar-link.active { 
        border-left: 4px solid <?= ($genreActuel === 'Femme') ? '#FF6B9D' : '#00b4d8' ?>; 
        background: rgba(0,0,0,0.2); 
    }
	@media (max-width: 576px) {
        .sidebar-custom {
            width: 0;
        }
        /* Si on veut forcer la sidebar à prendre tout l'écran */
        .sidebar-custom.open {
            width: 100% !important;
        }
    }
	.btn-close-white {
    filter: drop-shadow(0 0 5px rgba(0,0,0,0.5));
}

    /* 3. Media Query pour PC et Tablettes (Écrans > 576px) */
    @media (min-width: 577px) {
        .sidebar-custom.open {
            width: 280px !important;
        }
    }
</style>

<script>
    function toggleSidebar() {
        const s = document.getElementById("sidebar");
        const isOpen = s.style.width === "280px" || s.style.width === "100%";
        
        if (isOpen) {
            s.style.width = "0";
            s.classList.remove("open");
        } else {
            s.style.width = (window.innerWidth <= 576) ? "100%" : "280px";
            s.classList.add("open");
        }
    }
</script>