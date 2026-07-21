<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "db.php";

// Sécurité Admin
if (!isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: connexion.php");
    exit();
}

// Récupération des vendeurs avec leurs stats
$query = $pdo->query("
    SELECT u.idUtilisateur, u.nom, u.prenom, b.idBoutique,
    (SELECT COUNT(*) FROM produit p WHERE p.idBoutique = b.idBoutique) as nbProduits,
    (SELECT COUNT(*) 
     FROM commande c 
     WHERE c.idProduit IN (SELECT p.idProduit FROM produit p WHERE p.idBoutique = b.idBoutique)
    ) as nbCommandes
    FROM utilisateur u
    JOIN boutique b ON u.idUtilisateur = b.idUtilisateur
    WHERE u.typeCompte = 'Vendeur'
");
$vendeurs = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques Vendeurs - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* 1. Base globale */
    body { 
        background: url('images/7.PNG') no-repeat center center fixed; 
        background-size: cover; 
        min-height: 100vh; 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        margin: 0;
        padding: 0;
    }

    /* 2. Style "Glassmorphism" standardisé */
    .glass-card { 
        background: rgba(255, 255, 255, 0.9); 
        backdrop-filter: blur(15px); 
        -webkit-backdrop-filter: blur(15px); /* Compatibilité Safari */
        border-radius: 30px; 
        padding: 40px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        border: 1px solid rgba(255, 255, 255, 0.3); /* Ajoute un léger contour pour le style */
    }

    /* 3. Typographie et éléments de base */
    h2 { font-weight: 800; color: #333; }
    
    .table-responsive {
        margin-top: 20px;
    }

    /* 4. MEDIA QUERIES (Centralisées et propres) */
    @media (max-width: 992px) {
        .glass-card { 
            padding: 25px; 
            border-radius: 20px; 
        }
    }

    @media (max-width: 768px) {
        body { padding: 15px !important; }
        .glass-card { 
            padding: 20px; 
        }
        h2 { font-size: 1.5rem; }
    }
</style>
</head>
<body class="p-4">

<div class="container">
    <div class="glass-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0">Performance des Vendeurs 📈</h2>
            <a href="admin_dashboard.php" class="btn btn-outline-dark">Retour</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Vendeur</th>
                        <th class="text-center">Produits</th>
                        <th class="text-center">Commandes</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($vendeurs as $v): ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($v['prenom'] . ' ' . $v['nom']) ?></td>
                        <td class="text-center"><span class="stat-badge bg-info text-white"><?= $v['nbProduits'] ?></span></td>
                        <td class="text-center"><span class="stat-badge bg-success text-white"><?= $v['nbCommandes'] ?></span></td>
                        <td class="text-center">
                         <div class="d-flex flex-column gap-2">
                          <a href="boutique.php?id=<?= $v['idUtilisateur'] ?>" class="btn btn-sm btn-outline-primary">Boutique</a>
                          <a href="dashboard_vendeur.php?admin_view=<?= $v['idUtilisateur'] ?>" class="btn btn-sm btn-dark">Dashboard</a>
                        </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>