<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: connexion.php");
    exit();
}

// 1. Récupération des abonnements expirant sous 7 jours
$abonnements = $pdo->query("SELECT a.*, u.nom, u.prenom 
                            FROM abonnement_vendeur a 
                            JOIN utilisateur u ON a.idUtilisateur = u.idUtilisateur 
                            WHERE a.statut = 'Actif' 
                            ORDER BY a.dateFin ASC")->fetchAll();
// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['prolonger'])) {
    $idAbo = (int)$_POST['idAbonnement'];
    $idUser = (int)$_POST['idUtilisateur'];

    $pdo->beginTransaction();
    try {
        // 1. Prolonger la date de fin dans abonnement_vendeur
        $pdo->prepare("UPDATE abonnement_vendeur 
                       SET dateFin = DATE_ADD(dateFin, INTERVAL 30 DAY) 
                       WHERE idAbonnementVendeur = ?")->execute([$idAbo]);

        // 2. Ajouter la trace dans demande_abonnement
        $pdo->prepare("INSERT INTO demande_abonnement (idUtilisateur, numeroPayeur, montant, statut, dateDemande) 
                       VALUES (?, 'RENOUVELLEMENT', 2500, 'Valide', NOW())")->execute([$idUser]);

        $pdo->commit();
        // Recharge la page pour éviter le renvoi du formulaire au rafraîchissement
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Erreur lors de la prolongation.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Abonnements - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
		@media (max-width: 992px) {
        .glass-card {
            padding: 25px;
        }
        h2, h3 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        body {
            padding: 10px !important;
        }
        .glass-card {
            padding: 15px;
            border-radius: 20px;
        }
        /* Rendre le tableau défilant sur mobile */
        .table-responsive {
            display: block;
            width: 100%;
            overflow-x: auto;
        }
    }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="glass-card mb-4">
	<a href="admin_dashboard.php" class="btn btn-outline-secondary mb-4 rounded-pill">
            <i class="bi bi-arrow-left"></i> Retour Dashboard
        </a>
        <h2 class="fw-bold">Gestion des Abonnements</h2>
        <table class="table mt-4 align-middle">
    <thead>
        <tr>
            <th>Vendeur</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($abonnements as $a): 
            $expiring = (strtotime($a['dateFin']) - time()) < (7 * 86400); 
        ?>
        <tr class="<?= $expiring ? 'table-danger' : '' ?>">
            <td><?= htmlspecialchars($a['nom'] . ' ' . $a['prenom']) ?></td>
            <td><?= date('d/m/Y', strtotime($a['dateDebut'])) ?></td>
            <td><?= date('d/m/Y', strtotime($a['dateFin'])) ?></td>
            <td>
                <span class="badge bg-success"><?= $a['statut'] ?></span>
            </td>
            <td>
                <form method="POST" onsubmit="return confirm('Prolonger cet abonnement de 30 jours ?');">
                    <input type="hidden" name="idAbonnement" value="<?= $a['idAbonnementVendeur'] ?>">
                    <input type="hidden" name="idUtilisateur" value="<?= $a['idUtilisateur'] ?>">
                    <button type="submit" name="prolonger" class="btn btn-sm btn-primary">
                        +30j
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
    </div>

    <div class="glass-card">
        <h3 class="fw-bold">Envoyer une Notification</h3>
        <form action="envoyer_notif_groupee.php" method="POST">
            <div class="mb-3">
                <label>Destinataire :</label>
                <select name="idVendeur" class="form-select">
                    <option value="0">Tous les vendeurs</option>
                    <?php 
                    $vendeurs = $pdo->query("SELECT idUtilisateur, nom FROM utilisateur WHERE typeCompte = 'Vendeur'")->fetchAll();
                    foreach($vendeurs as $v): ?>
                        <option value="<?= $v['idUtilisateur'] ?>"><?= $v['nom'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Message :</label>
                <textarea name="message" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </div>
</div>
</body>
</html>