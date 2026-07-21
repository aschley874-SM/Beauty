<?php
session_start();
require_once "db.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Vérification sécurité renforcée
if (!isset($_SESSION['idUtilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// 2. RE-CHARGEMENT DU TYPE DE COMPTE DEPUIS LA BASE
$stmt = $pdo->prepare("SELECT typeCompte FROM utilisateur WHERE idUtilisateur = ?");
$stmt->execute([$_SESSION['idUtilisateur']]);
$user = $stmt->fetch();

if ($user) {
    $_SESSION['typeCompte'] = $user['typeCompte'];
} else {
    // Si l'utilisateur n'existe plus en base
    header("Location: connexion.php");
    exit();
}

// 3. Sécurité d'accès
if ($_SESSION['typeCompte'] !== 'Vendeur' && $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: index.php");
    exit();
}

// Détermination de l'ID cible
$idVendeur = (isset($_GET['admin_view']) && $_SESSION['typeCompte'] === 'Admin')
             ? (int)$_GET['admin_view']
             : $_SESSION['idUtilisateur'];

// Création du suffixe pour les liens
$adminView = '';

if (isset($_GET['admin_view']) && $_SESSION['typeCompte'] === 'Admin') {
    $adminView = '?admin_view=' . $idVendeur;
}

// 4. Détermination de l'ID cible (Admin ou Vendeur standard)
$idVendeur = (isset($_GET['admin_view']) && $_SESSION['typeCompte'] === 'Admin') 
             ? (int)$_GET['admin_view'] 
             : $_SESSION['idUtilisateur'];

// ... la suite de votre code ...

// 3. Récupération des compteurs avec le bon $idVendeur
// Produits
$stmt = $pdo->prepare("SELECT COUNT(*) FROM produit WHERE idBoutique = (SELECT idBoutique FROM boutique WHERE idUtilisateur = ?)");
$stmt->execute([$idVendeur]);
$totalProduits = $stmt->fetchColumn();

// Requête corrigée avec le nom exact : statutCommande
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM commande c 
    JOIN produit p ON c.idProduit = p.idProduit 
    JOIN boutique b ON p.idBoutique = b.idBoutique 
    WHERE b.idUtilisateur = ? AND c.statutCommande = 'En attente'
");
$stmt->execute([$idVendeur]);
$totalCommandes = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT prenom, nom
    FROM utilisateur
    WHERE idUtilisateur = ?
");
$stmt->execute([$idVendeur]);
$vendeur = $stmt->fetch();


// Notifications
$stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE idVendeur = :idVendeur AND estLu = 0");
$stmt->execute(['idVendeur' => $idVendeur]);
$totalNotifs = $stmt->fetchColumn();

$stmtAbo = $pdo->prepare("SELECT statut FROM abonnement_vendeur WHERE idUtilisateur = ? ORDER BY idAbonnementVendeur DESC LIMIT 1");
$stmtAbo->execute([$_SESSION['idUtilisateur']]);
$abo = $stmtAbo->fetch();
$statut = $abo['statut'] ?? 'Aucun';

$stmtSub = $pdo->prepare("SELECT dateFin FROM abonnement_vendeur WHERE idUtilisateur = ? ORDER BY idAbonnementVendeur DESC LIMIT 1");
$stmtSub->execute([$idVendeur]);
$subInfo = $stmtSub->fetch();

$peutRenouveler = false;
if ($statut === 'Actif' && $subInfo) {
    // Si l'expiration est dans moins de 7 jours (7 * 86400 secondes)
    if ((strtotime($subInfo['dateFin']) - time()) < (7 * 86400)) {
        $peutRenouveler = true;
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Dashboard - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .nav-card { position: relative; background: white; border-radius: 20px; padding: 25px; text-align: center; transition: 0.3s; text-decoration: none; color: #333; display: block; border: 1px solid #eee; }
        .nav-card:hover { transform: translateY(-5px); border-color: #FF6B9D; color: #FF6B9D; }
        .icon-box { font-size: 2.5rem; color: #FF6B9D; }
        .btn-pink { background-color: #FF6B9D; color: white; border: none; }
        .btn-pink:hover { background-color: #ff4d88; color: white; }
		@media (max-width: 992px) {
        .col-md-4 { 
            flex: 0 0 50%; 
            max-width: 50%; 
        }
        .glass-card { padding: 30px; }
    }

    /* Pour les Mobiles */
    @media (max-width: 576px) {
        .col-md-4 { 
            flex: 0 0 100%; 
            max-width: 100%; 
        }
        .glass-card { 
            padding: 20px; 
            border-radius: 20px; 
        }
        .icon-box { font-size: 2rem; } /* Icônes plus petites sur mobile */
        h5 { font-size: 0.9rem; }     /* Texte plus compact */
        .container { padding-left: 10px; padding-right: 10px; }
    }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 glass-card">
            <h2 class="fw-bold mb-4">Mon Espace Vendeur</h2>
			<?php if(isset($_SESSION['message'])): ?>
             <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>

           <?php if(isset($_SESSION['erreur'])): ?>
           <div class="alert alert-danger"><?= $_SESSION['erreur']; unset($_SESSION['erreur']); ?></div>
           <?php endif; ?>
		   
			<?php if(isset($_GET['admin_view']) && $_SESSION['typeCompte'] === 'Admin'): ?>
            <div class="mb-4">
            <a href="statistiques_globales.php" class="btn btn-warning">⬅ Retour au Panel Admin</a>
            </div>
            <?php endif; ?>
            <p class="text-muted mb-5">
                Bienvenue <?= htmlspecialchars($vendeur['prenom'] . ' ' . $vendeur['nom']) ?>, gérez votre boutique.</p>
            
            <div class="row g-4">
                <a href="mes_produits.php<?= $adminView ?>" class="col-md-4 col-sm-6 text-decoration-none">
                    <div class="nav-card">
                        <i class="bi bi-box-seam icon-box"></i><h5>Mes Produits</h5>
                        <span class="badge rounded-pill bg-primary position-absolute top-0 end-0 m-3"><?= $totalProduits ?></span>
                    </div>
                </a>

                <a href="commandes_vendeur.php<?= $adminView ?>" class="col-md-4 col-sm-6 text-decoration-none">
                    <div class="nav-card">
                        <i class="bi bi-cart-check icon-box"></i><h5>Commandes</h5>
                        <?php if($totalCommandes > 0): ?>
                            <span class="badge rounded-pill bg-warning position-absolute top-0 end-0 m-3"><?= $totalCommandes ?></span>
                        <?php endif; ?>
                    </div>
                </a>

                <a href="#" data-bs-toggle="modal" data-bs-target="#abonnementModal" class="col-md-4 col-sm-6 text-decoration-none">
                  <div class="nav-card">
                   <i class="bi bi-calendar-check icon-box"></i>
                   <h5>Mon Abonnement</h5>
                  </div>
                </a>

               <a href="notifications.php<?= $adminView ?>" class="col-md-4 col-sm-6 text-decoration-none">
                    <div class="nav-card">
                        <i class="bi bi-bell icon-box"></i><h5>Notifications</h5>
                        <?php if($totalNotifs > 0): ?>
                            <span class="badge rounded-pill bg-danger position-absolute top-0 end-0 m-3"><?= $totalNotifs ?></span>
                        <?php endif; ?>
                    </div>
                </a>

                <a href="boutique.php?admin_view=<?= $idVendeur ?>" class="col-md-4 col-sm-6 text-decoration-none">
                  <div class="nav-card">
                  <i class="bi bi-eye icon-box"></i>
                   <h5>Voir la Boutique</h5>
                  </div>
                </a>

                <a href="profil.php<?= $adminView ?>" class="col-md-4 col-sm-6 text-decoration-none">
                    <div class="nav-card"><i class="bi bi-person-gear icon-box"></i><h5>Mon Profil</h5></div>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="abonnementModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Renouvellement d'abonnement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Votre demande sera traitée par l'administrateur.</p>
		<p>Statut actuel : 
   <span class="badge <?= ($statut === 'Actif') ? 'bg-success' : 'bg-warning' ?>">
       <?= htmlspecialchars($statut) ?>
   </span>
</p>
       <form action="demande_abonnement.php" method="POST">
    <!-- Ajout de ce champ caché pour que le script sache pour qui est la demande -->
    <input type="hidden" name="idVendeurCible" value="<?= $idVendeur ?>">
    
    <p>Voulez-vous soumettre une demande de renouvellement pour votre compte ?</p>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        <?php if ($statut !== 'Actif' || $peutRenouveler): ?>
        <button type="submit" class="btn btn-pink">
            <?= ($peutRenouveler) ? "Demander le renouvellement" : "Confirmer la demande" ?>
        </button>
    <?php else: ?>
        <button type="button" class="btn btn-success" disabled>Abonnement Actif</button>
    <?php endif; ?>
    </div>
</form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>