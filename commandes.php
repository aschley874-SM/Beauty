<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['idUtilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// Requête optimisée : on lie la commande aux détails et aux produits
$sql = "SELECT c.*, dc.quantite, dc.prixUnitaire, p.nomProduit, p.imagePrincipale 
        FROM commande c 
        JOIN detail_commande dc ON c.idCommande = dc.idCommande 
        JOIN produit p ON dc.idProduit = p.idProduit 
        WHERE c.idAcheteur = ? 
        ORDER BY c.dateCommande DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['idUtilisateur']]);
$commandes = $stmt->fetchAll();

$stmtCat = $pdo->query("SELECT * FROM categorie ORDER BY genre ASC, nomCategorie ASC");
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

// 3. Transformation des données
$categoriesParGenre = [];
foreach ($categories as $cat) {
    // Si le genre est NULL, on le classe dans "Général" ou "Autre"
    $genre = $cat['genre'] ?? 'Général';
    $categoriesParGenre[$genre][] = $cat;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Commandes - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: url('images/7.PNG') fixed center/cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
        .table { background: transparent !important; }
        .status-badge { padding: 8px 15px; border-radius: 20px; font-weight: 600; }
        
        /* --- RESPONSIVE DESIGN --- */
        @media (max-width: 992px) {
            .glass-card { padding: 25px; }
        }
        @media (max-width: 576px) {
            .container { padding-left: 10px !important; padding-right: 10px !important; }
            .glass-card { padding: 15px; border-radius: 20px; }
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="bi bi-bag-fill text-primary"></i> Mes Commandes</h2>
                <a href="profil.php" class="btn btn-outline-dark rounded-pill"><i class="bi bi-arrow-left"></i> Retour</a>
            </div>
<div class="row g-4">
<div class="text-center my-5">
    <h1 class="fw-bold" style="color: #FF6B9D; letter-spacing: 1px;">
        <i class="bi bi-bag-heart"></i> Par où souhaitez-vous commander ?
    </h1>
    <p class="text-muted">Sélectionnez une catégorie pour explorer nos produits.</p>
</div>
    <?php foreach ($categoriesParGenre as $genre => $listeCategories): ?>
    <h3 class="fw-bold my-4"><?= htmlspecialchars($genre) ?></h3>
    <div class="row g-4 mb-5">
        <?php foreach ($listeCategories as $cat): ?>
            <div class="col-md-3">
                <a href="produits.php?id=<?= $cat['idCategorie'] ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100">
                        <img src="images/<?= htmlspecialchars($cat['logoCategorie']) ?>" 
                             class="rounded-circle mx-auto mb-3 border shadow-sm" 
                             width="80" height="80" style="object-fit:cover;">
                        <h6 class="fw-bold text-dark"><?= htmlspecialchars($cat['nomCategorie']) ?></h6>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
    </div>
            <?php if (empty($commandes)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-bag fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Vous n'avez pas encore passé de commande.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Qté</th>
                <th>Total</th>
                <th>Date</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($commandes)): ?>
            <tr><td colspan="5" class="text-center">Aucune commande trouvée.</td></tr>
        <?php else: ?>
            <?php foreach($commandes as $cmd): ?>
                <tr>
                    <td>
                        <img src="<?= htmlspecialchars($cmd['imagePrincipale']) ?>" width="50" height="50" class="rounded shadow-sm" style="object-fit:cover;">
                        <span class="ms-2 fw-bold"><?= htmlspecialchars($cmd['nomProduit']) ?></span>
                    </td>
                    <td><?= $cmd['quantite'] ?></td>
                    <td class="fw-bold"><?= number_format($cmd['quantite'] * $cmd['prixUnitaire'], 0) ?> F</td>
                    <td><?= date('d/m/Y', strtotime($cmd['dateCommande'])) ?></td>
                    <td>
                        <span class="badge status-badge <?= $cmd['statutCommandee'] == 'Confirmee' ? 'bg-success' : 'bg-warning text-dark' ?>">
                            <?= htmlspecialchars($cmd['statutCommandee']) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>