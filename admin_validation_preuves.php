<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

// Sécurité Admin
if (!isset($_SESSION['idUtilisateur']) || !isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: connexion.php");
    exit();
}

// Requête optimisée
$commandes = $pdo->query("SELECT c.*, 
                                 a.nom AS nomAcheteur, a.prenom AS prenomAcheteur,
                                 v.nom AS nomVendeur, v.prenom AS prenomVendeur,
                                 b.idUtilisateur AS idVendeur 
                          FROM commande c 
                          JOIN utilisateur a ON c.idAcheteur = a.idUtilisateur 
                          JOIN produit p ON c.idProduit = p.idProduit 
                          JOIN boutique b ON p.idBoutique = b.idBoutique 
                          JOIN utilisateur v ON b.idUtilisateur = v.idUtilisateur
                          ORDER BY c.dateCommande DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation des Preuves - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background: url('images/7.PNG') no-repeat center center fixed; 
            background-size: cover; 
            min-height: 100vh; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .glass-card { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(15px); 
            border-radius: 30px; 
            padding: 40px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
		/* Empêche le voile sombre de couvrir l'écran */
.modal-backdrop {
    display: none !important;
}

/* Assure que la modale est bien cliquable */
.modal {
    pointer-events: none;
}
.modal-dialog {
    pointer-events: auto;
}
        @media (max-width: 768px) {
            .glass-card { padding: 20px; border-radius: 20px; }
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="glass-card">
        <a href="admin_dashboard.php" class="btn btn-outline-secondary mb-4 rounded-pill">
            <i class="bi bi-arrow-left"></i> Retour Dashboard
        </a>
        <h2 class="fw-bold mb-4">Validation des Preuves</h2>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Vendeur</th>
                        <th>Preuve</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                   <?php foreach($commandes as $c): ?>
    <tr>
        <td>
            <strong>Vendeur:</strong> <?= htmlspecialchars($c['prenomVendeur'] . ' ' . $c['nomVendeur']) ?><br>
            <small class="text-muted">Acheteur: <?= htmlspecialchars($c['prenomAcheteur'] . ' ' . $c['nomAcheteur']) ?></small>
        </td>
        <td>
            <?php if ($c['preuveVendeur']): ?>
                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#imgModal<?= $c['idCommande'] ?>">Voir Preuve</button>
            <?php else: ?>
                <span class="text-danger small">Aucune preuve</span>
            <?php endif; ?>
        </td>
        <td>
            <span class="badge <?= $c['statutConfirmation'] == 'Confirme' ? 'bg-success' : 'bg-warning' ?>">
                <?= htmlspecialchars($c['statutConfirmation']) ?>
            </span>
        </td>
        <td>
            <?php if (!$c['preuveVendeur']): ?>
                <a href="envoyer_notif.php?id=<?= $c['idVendeur'] ?>&type=rappel" class="btn btn-sm btn-warning">Rappel</a>
            <?php else: ?>
                <div class="btn-group">
                    <a href="traiter_preuve.php?id=<?= $c['idCommande'] ?>&action=confirmer" class="btn btn-sm btn-success"><i class="bi bi-check"></i></a>
                    <a href="traiter_preuve.php?id=<?= $c['idCommande'] ?>&action=refuser" class="btn btn-sm btn-danger"><i class="bi bi-x"></i></a>
                </div>
            <?php endif; ?>
            
            <a href="supprimer_commande.php?id=<?= $c['idCommande'] ?>" 
               class="btn btn-sm btn-outline-danger ms-1" 
               onclick="return confirm('Supprimer définitivement ?');">
               <i class="bi bi-trash"></i>
            </a>
        </td>
    </tr>

                    <!-- Ajoutez data-bs-backdrop="false" ici -->
<div class="modal fade" id="imgModal<?= $c['idCommande'] ?>" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg"> <!-- modal-lg agrandit la fenêtre -->
        <div class="modal-content" style="background: rgba(255,255,255,0.95);">
            <div class="modal-header">
                <h5 class="modal-title">Preuve de vente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <!-- L'image prend toute la largeur -->
                <img src="<?= $c['preuveVendeur'] ?>" class="img-fluid" style="width: 100%; height: auto;">
            </div>
        </div>
    </div>
</div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>