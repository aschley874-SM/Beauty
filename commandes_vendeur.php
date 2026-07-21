<?php
session_start();
require_once "db.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Sécurité : Vérifier si connecté
if (!isset($_SESSION['idUtilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// 2. Vérification des permissions
$estVendeur = ($_SESSION['typeCompte'] === 'Vendeur');
$estAdmin = ($_SESSION['typeCompte'] === 'Admin');

if (!$estVendeur && !($estAdmin && isset($_GET['admin_view']))) {
    header("Location: dashboard_vendeur.php");
    exit();
}

// 3. Détermination de l'ID cible
$idVendeur = $estAdmin ? (int)$_GET['admin_view'] : $_SESSION['idUtilisateur'];

// 4. Récupérer le filtre
$filtre = $_GET['statut'] ?? 'Tous';

// 5. Construction de la requête corrigée
$sql = "SELECT c.*, p.nomProduit 
        FROM commande c 
        JOIN produit p ON c.idProduit = p.idProduit 
        JOIN boutique b ON p.idBoutique = b.idBoutique 
        WHERE b.idUtilisateur = ?"; // On filtre via la boutique

if ($filtre !== 'Tous') {
    $sql .= " AND c.statutCommande = ?"; // Attention : utilisez le nom exact de la colonne (statutCommande)
    $stmt = $pdo->prepare($sql . " ORDER BY c.dateCommande DESC");
    $stmt->execute([$idVendeur, $filtre]);
} else {
    $stmt = $pdo->prepare($sql . " ORDER BY c.dateCommande DESC");
    $stmt->execute([$idVendeur]);
}
$commandes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Commandes - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .table { background: transparent; }
        
        @media (max-width: 992px) {
            .glass-card { padding: 30px; }
        }
        @media (max-width: 576px) {
            .glass-card { padding: 20px; border-radius: 20px; }
            h2 { font-size: 1.5rem; }
            .btn-group { display: flex; flex-wrap: wrap; gap: 5px; }
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="glass-card">
        <?php 
        $backUrl = isset($_GET['admin_view']) ? "dashboard_vendeur.php?admin_view=" . $idVendeur : "dashboard_vendeur.php";
         ?>
        <a href="<?= $backUrl ?>" class="btn btn-outline-secondary mb-4 rounded-pill">
        <i class="bi bi-arrow-left"></i> Retour au Dashboard
        </a>
        <h2 class="fw-bold mb-4">Mes Commandes</h2>
        
        <div class="mb-4 btn-group">
        <?php $adminParam = isset($_GET['admin_view']) ? '&admin_view=' . $idVendeur : ''; ?>
        <a href="?statut=Tous<?= $adminParam ?>" class="btn btn-outline-dark rounded-pill <?= $filtre == 'Tous' ? 'active' : '' ?>">Tous</a>
        <a href="?statut=En attente<?= $adminParam ?>" class="btn btn-outline-warning rounded-pill <?= $filtre == 'En attente' ? 'active' : '' ?>">En attente</a>
        <a href="?statut=Confirmee<?= $adminParam ?>" class="btn btn-outline-primary rounded-pill <?= $filtre == 'Confirmee' ? 'active' : '' ?>">Confirmées</a>
        <a href="?statut=En preparation<?= $adminParam ?>" class="btn btn-outline-info rounded-pill <?= $filtre == 'En preparation' ? 'active' : '' ?>">En prépa</a>
        </div>
        
		<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Statut mis à jour avec succès !
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($commandes)): ?>
                        <tr><td colspan="4" class="text-center text-muted">Aucune commande trouvée.</td></tr>
                    <?php else: ?>
                        <?php foreach($commandes as $c): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($c['dateCommande'])) ?></td>
                            <td><?= htmlspecialchars($c['nomProduit']) ?></td>
                            <td><?= number_format($c['montantTotal'], 0, ',', ' ') ?> F</td>
                           <td>
    <div class="mb-2">
        <span class="badge 
            <?= $c['statutCommande'] == 'En attente' ? 'bg-warning text-dark' : 
               ($c['statutCommande'] == 'En preparation' ? 'bg-primary' : 
               ($c['statutCommande'] == 'Confirmee' ? 'bg-info' : 'bg-success')) ?>">
            <?= htmlspecialchars($c['statutCommande']) ?>
        </span>
    </div>

<div class="btn-group btn-group-sm">
    <?php if ($c['statutCommande'] == 'En attente'): ?>
        <a href="modifier_statut.php?id=<?= $c['idCommande'] ?>&statut=En preparation" class="btn btn-outline-primary">Préparer</a>
    
    <?php elseif ($c['statutCommande'] == 'En preparation'): ?>
        <a href="modifier_statut.php?id=<?= $c['idCommande'] ?>&statut=Confirmee" class="btn btn-outline-success">Confirmer</a>
    
    <?php elseif ($c['statutCommande'] == 'Confirmee'): ?>
        <?php if (!empty($c['preuveVendeur'])): ?>
            <span class="badge bg-success rounded-pill">
                <i class="bi bi-check-circle"></i> Preuve envoyée
            </span>
        <?php else: ?>
            <button type="button" 
        class="btn btn-outline-info btn-sm" 
        data-bs-toggle="modal" 
        data-bs-target="#preuveModal<?= $c['idCommande'] ?>">
    Ajouter Preuve
</button>
        <?php endif; ?>
    <?php endif; ?>
</div>
</td>
                        </tr>
						<!-- LE MODAL DOIT ÊTRE ICI, À L'INTÉRIEUR DE LA BOUCLE -->
    <div class="modal fade" id="preuveModal<?= $c['idCommande'] ?>" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
                <form action="upload_preuve.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="idCommande" value="<?= $c['idCommande'] ?>">
                    <div class="modal-header">
                        <h5 class="modal-title">Preuve de commande</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label>Capture d'écran :</label>
                        <input type="file" name="preuve" class="form-control" accept="image/*" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Envoyer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
						
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>