<?php
session_start();
require_once "db.php";

// 1. Sécurité : Vérification Admin
if (!isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: connexion.php");
    exit();
}

// 2. Traitement des actions (Suppression, Modification, Désactivation)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    
    if (isset($_POST['supprimer'])) {
        $pdo->prepare("DELETE FROM utilisateur WHERE idUtilisateur = ?")->execute([$id]);
    } 
    elseif (isset($_POST['desactiver'])) {
        $pdo->prepare("UPDATE utilisateur SET statutCompte = 'Suspendu' WHERE idUtilisateur = ?")->execute([$id]);
    } 
    elseif (isset($_POST['activer'])) {
        $pdo->prepare("UPDATE utilisateur SET statutCompte = 'Actif' WHERE idUtilisateur = ?")->execute([$id]);
    } 
    
    // --- LOGIQUE Vendeur / Acheteur ---
    elseif (isset($_POST['changer_acheteur'])) {
        // Rétrograder en Acheteur : on supprime les abonnements et demandes liées
        $pdo->prepare("UPDATE utilisateur SET typeCompte = 'Acheteur' WHERE idUtilisateur = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM abonnement_vendeur WHERE idUtilisateur = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM demande_abonnement WHERE idUtilisateur = ?")->execute([$id]);
    } 
    elseif (isset($_POST['changer_vendeur'])) {
        // Passer en Vendeur : on crée l'abonnement et la demande validée
        $pdo->beginTransaction();
        try {
            $pdo->prepare("UPDATE utilisateur SET typeCompte = 'Vendeur' WHERE idUtilisateur = ?")->execute([$id]);
            
            // 1. Inserer demande valide
            $pdo->prepare("INSERT INTO demande_abonnement (idUtilisateur, numeroPayeur, montant, statut, dateDemande) VALUES (?, 'ADMIN_FORCE', 0, 'Valide', NOW())")->execute([$id]);
            
            // 2. Inserer abonnement actif (30 jours)
            $pdo->prepare("INSERT INTO abonnement_vendeur (idUtilisateur, dateDebut, dateFin, statut) VALUES (?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Actif')")->execute([$id]);
            
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
}

// 3. Récupération des utilisateurs
$utilisateurs = $pdo->prepare("SELECT * FROM utilisateur WHERE idUtilisateur != ? ORDER BY dateInscription DESC");
$utilisateurs->execute([$_SESSION['idUtilisateur']]);
$utilisateurs = $utilisateurs->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Utilisateurs - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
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
<body class="p-3">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Gestion des Utilisateurs 👥</h2>
                <a href="admin_dashboard.php" class="btn btn-outline-dark">Retour</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nom & Prénom</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($utilisateurs as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="badge <?= $u['typeCompte'] == 'Vendeur' ? 'bg-primary' : 'bg-info' ?>">
                                    <?= $u['typeCompte'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= $u['statutCompte'] == 'Actif' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $u['statutCompte'] ?>
                                </span>
                            </td>
                            <td>
							<?php if ($u['typeCompte'] !== 'Admin'): ?>
<form method="POST" class="d-flex gap-1 flex-wrap">
    <input type="hidden" name="id" value="<?= $u['idUtilisateur'] ?>">

    <!-- Boutons de changement de rôle -->
    <?php if($u['typeCompte'] === 'Vendeur'): ?>
        <button type="submit" name="changer_acheteur" class="btn btn-sm btn-warning" title="Passer Acheteur">📉</button>
    <?php elseif($u['typeCompte'] === 'Acheteur'): ?>
        <button type="submit" name="changer_vendeur" class="btn btn-sm btn-info" title="Passer Vendeur">📈</button>
    <?php endif; ?>

    <a href="profil.php?id=<?= $u['idUtilisateur'] ?>" class="btn btn-sm btn-dark" title="Voir Profil">👁️</a>
	
    <!-- Activation / Désactivation -->
    <button type="submit" name="<?= $u['statutCompte'] === 'Actif' ? 'desactiver' : 'activer' ?>" 
            class="btn btn-sm <?= $u['statutCompte'] === 'Actif' ? 'btn-secondary' : 'btn-success' ?>">
        <?= $u['statutCompte'] === 'Actif' ? '🚫' : '✅' ?>
    </button>
    
    <button type="submit" name="supprimer" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">🗑️</button>
</form>
							<?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>