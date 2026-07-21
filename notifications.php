<?php
session_start();
require_once "db.php";

// --- REDIRECTION DES ACHETEURS ---
if (!isset($_SESSION['idUtilisateur']) || $_SESSION['typeCompte'] === 'Acheteur') {
    header("Location: connexion.php"); // Redirige les acheteurs vers l'accueil
    exit();
}
// ---------------------------------

// Reste de ton code (Détermination ID, compteurs, etc.)

// 2. Vérification des permissions
// On autorise si c'est un Vendeur OU si c'est un Admin consultant une vue
$estVendeur = ($_SESSION['typeCompte'] === 'Vendeur');
$estAdmin = ($_SESSION['typeCompte'] === 'Admin');

if (!$estVendeur && !($estAdmin && isset($_GET['admin_view']))) {
    // Si ce n'est ni un vendeur, ni un admin en mode "vue", on refuse
    header("Location: dashboard_vendeur.php");
    exit();
}

// 3. Détermination de l'ID cible
$idVendeur = $estAdmin ? (int)$_GET['admin_view'] : $_SESSION['idUtilisateur'];

// 4. Récupération
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE idVendeur = ? ORDER BY date_creation DESC");
$stmt->execute([$idVendeur]);
$notifications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <title>Mes Notifications</title>
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        
        @media (max-width: 992px) {
            .glass-card { padding: 30px; }
        }
        @media (max-width: 576px) {
            .glass-card { padding: 20px; border-radius: 20px; }
            h3 { font-size: 1.5rem; }
        }
    </style>
</head>
<body class="p-4">
    <div class="container glass-card" style="max-width: 600px;">
        <?php 
        $backUrl = isset($_GET['admin_view']) ? "dashboard_vendeur.php?admin_view=" . $idVendeur : "dashboard_vendeur.php";
         ?>
        <a href="<?= $backUrl ?>" class="btn btn-outline-secondary mb-4 rounded-pill">
        <i class="bi bi-arrow-left"></i> Retour au Dashboard
        </a>
        
        <h3 class="fw-bold mb-4">Mes Notifications</h3>
        
        <div class="list-group shadow-sm">
    <?php if (empty($notifications)): ?>
        <p class="text-muted text-center py-4">Aucune notification pour le moment.</p>
    <?php else: ?>
        <?php foreach($notifications as $n): ?>
            <div class="list-group-item p-3 <?= $n['estLu'] ? 'bg-white' : 'bg-light border-start border-primary border-4' ?>">
                <p class="mb-1"><?= htmlspecialchars($n['message']) ?></p>
                <small class="text-muted"><?= $n['date_creation'] ?></small>
                
                <?php if (!$estAdmin): ?>
                    <div class="mt-2">
                        <?php if (!$n['estLu']): ?>
                            <a href="action_vendeur.php?action=marquer_lu&id=<?= $n['idNotif'] ?>" class="text-primary small text-decoration-none me-3">
                                <i class="bi bi-check-circle"></i> Lu
                            </a>
                        <?php endif; ?>
                        <a href="action_vendeur.php?action=supprimer_notif&id=<?= $n['idNotif'] ?>" class="text-danger small text-decoration-none" onclick="return confirm('Êtes-vous sûr ?');">
                            <i class="bi bi-trash"></i> Supprimer
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</div>
</body>
</html>