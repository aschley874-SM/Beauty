<?php
session_start();
require_once "db.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Sécurité Admin
if (!isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: connexion.php");
    exit();
}

// 2. Traitement des actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $idDemande = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $idVendeur = isset($_GET['vendeur']) ? (int)$_GET['vendeur'] : 0;

    switch ($action) {
        case 'valider':
            if ($idDemande > 0 && $idVendeur > 0) {
                $pdo->beginTransaction();
                try {
                    $pdo->prepare("UPDATE demande_abonnement SET statut = 'Valide' WHERE idDemande = ?")->execute([$idDemande]);
                    $pdo->prepare("UPDATE utilisateur SET typeCompte = 'Vendeur' WHERE idUtilisateur = ?")->execute([$idVendeur]);
                    $pdo->prepare("UPDATE abonnement_vendeur SET statut = 'Actif', dateDebut = NOW(), dateFin = DATE_ADD(NOW(), INTERVAL 30 DAY) WHERE idUtilisateur = ? AND statut = 'En_attente'")->execute([$idVendeur]);
                    $pdo->commit();
                } catch (Exception $e) {
                    $pdo->rollBack();
                }
            }
            break;

        case 'rejeter':
            if ($idDemande > 0 && $idVendeur > 0) {
                $pdo->prepare("UPDATE demande_abonnement SET statut = 'Rejete' WHERE idDemande = ?")->execute([$idDemande]);
                $pdo->prepare("UPDATE abonnement_vendeur SET statut = 'Suspendu' WHERE idUtilisateur = ? AND statut = 'En_attente'")->execute([$idVendeur]);
            }
            break;

        case 'supprimer_historique':
            if ($idDemande > 0) {
                $pdo->prepare("DELETE FROM demande_abonnement WHERE idDemande = ?")->execute([$idDemande]);
            }
            break;
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// 3. Récupération des données
$enAttente = $pdo->query("SELECT d.*, u.nom, u.prenom, u.email 
                          FROM demande_abonnement d 
                          JOIN utilisateur u ON d.idUtilisateur = u.idUtilisateur 
                          WHERE d.statut = 'En attente'")->fetchAll();

$historique = $pdo->query("SELECT d.*, u.nom, u.prenom, u.email, d.numeroPayeur 
                           FROM demande_abonnement d 
                           JOIN utilisateur u ON d.idUtilisateur = u.idUtilisateur 
                           WHERE d.statut != 'En attente'")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation Vendeurs - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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
        -webkit-backdrop-filter: blur(15px); 
        border-radius: 30px; 
        padding: 40px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* 3. Ajustements des éléments */
    h2 { font-weight: 800; color: #333; }
    
    .table-responsive {
        margin-top: 20px;
    }

    /* 4. MEDIA QUERIES (Responsivité) */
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
        
        /* Boutons pleine largeur sur mobile pour faciliter le clic */
        .btn-sm { 
            display: block; 
            width: 100%; 
            margin-bottom: 5px; 
        }
    }
</style>
</head>
<body class="p-4">

<div class="container">
    <div class="glass-card mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0">Demandes en attente</h2>
            <a href="admin_dashboard.php" class="btn btn-outline-dark">Retour</a>
        </div>
        
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Utilisateur</th><th>Email</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($enAttente as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?></td>
                        <td><?= htmlspecialchars($d['email']) ?></td>
                        <td>
                            <a href="?action=valider&id=<?= $d['idDemande'] ?>&vendeur=<?= $d['idUtilisateur'] ?>" class="btn btn-sm btn-success">✅ Valider</a>
                            <a href="?action=rejeter&id=<?= $d['idDemande'] ?>&vendeur=<?= $d['idUtilisateur'] ?>" class="btn btn-sm btn-danger">❌ Rejeter</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="glass-card">
        <h2 class="mb-4">Historique des décisions</h2>
        <div class="table-responsive">
          <table class="table table-sm text-muted">
    <thead>
        <tr>
            <th>Utilisateur</th>
            <th>Email</th>
            <th>Numéro Payeur</th>
            <th>Statut</th>
            <th>Action</th> <!-- Nouvelle colonne -->
        </tr>
    </thead>
    <tbody>
    <?php foreach($historique as $h): ?>
    <tr>
        <td><?= htmlspecialchars($h['prenom'] . ' ' . $h['nom']) ?></td>
        <td><?= htmlspecialchars($h['email']) ?></td>
        <td><?= htmlspecialchars($h['numeroPayeur']) ?></td>
        <td>
            <span class="badge bg-<?= $h['statut'] == 'Valide' ? 'success' : 'danger' ?>">
                <?= htmlspecialchars($h['statut']) ?>
            </span>
        </td>
        <td class="text-center">
    <a href="?action=supprimer_historique&id=<?= $h['idDemande'] ?>" 
       class="btn btn-sm btn-outline-danger" 
       title="Supprimer"
       onclick="return confirm('Supprimer définitivement cette demande ?');">
       <i class="bi bi-trash3"></i>
    </a>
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