<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "db.php"; // doit contenir la variable $pdo

// Vérification de la connexion
if (!isset($pdo)) {
    die("Erreur : la connexion à la base de données n'est pas disponible.");
}

// Vérification Admin
if (
    !isset($_SESSION['idUtilisateur']) ||
    !isset($_SESSION['typeCompte']) ||
    $_SESSION['typeCompte'] !== 'Admin'
) {
    header("Location: connexion.php");
    exit();
}

try {

    // Statistiques
    $stats = [
        'vendeurs'  => 0,
        'acheteurs' => 0,
        'produits'  => 0,
        'commandes' => 0,
        'boutiques' => 0
    ];

    // Comptage utilisateurs
    $sql = "SELECT typeCompte, COUNT(*) AS total
            FROM utilisateur
            GROUP BY typeCompte";

    $res = $pdo->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);

    $stats['vendeurs']  = $res['Vendeur']  ?? 0;
    $stats['acheteurs'] = $res['Acheteur'] ?? 0;

    // Produits
    $stats['produits'] = $pdo->query("SELECT COUNT(*) FROM produit")->fetchColumn();

    // Commandes
    $stats['commandes'] = $pdo->query("SELECT COUNT(*) FROM commande")->fetchColumn();

    // Boutiques
    $stats['boutiques'] = $pdo->query("SELECT COUNT(*) FROM boutique")->fetchColumn();

    // Demandes d'abonnement
    $req = $pdo->prepare("
        SELECT *
        FROM demande_abonnement
        WHERE statut = ?
    ");

    $req->execute(['En attente']);
    $demandes = $req->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .nav-card { background: #fff; padding: 30px; border-radius: 20px; text-align: center; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid #eee; position: relative; display: block; }
        .nav-card:hover { transform: translateY(-10px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .icon-box { font-size: 2.5rem; display: block; margin-bottom: 10px; }
        .stat-card { padding: 20px; border-radius: 20px; color: white; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }

        /* Media Queries */
        @media (max-width: 992px) {
            .glass-card { padding: 25px; }
        }
        @media (max-width: 768px) {
            .nav-card { padding: 20px; }
            .icon-box { font-size: 2rem; }
        }
    </style>
</head>
<body class="p-3">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 glass-card">
            
            <h2 class="fw-bold mb-2">Espace Administration 🛡️</h2>
            <p class="text-muted mb-4">Bienvenue, gérez votre plateforme ici.</p>

            <div class="row g-3 mb-5">
            <div class="col-md col-6"><div class="stat-card bg-primary"><h6>Vendeurs</h6><h3><?= $stats['vendeurs'] ?></h3></div></div>
    <div class="col-md col-6"><div class="stat-card bg-success"><h6>Acheteurs</h6><h3><?= $stats['acheteurs'] ?></h3></div></div>
            <div class="col-md col-6"><div class="stat-card bg-warning text-dark"><h6>Boutiques</h6><h3><?= $stats['boutiques'] ?></h3></div></div> <div class="col-md col-6"><div class="stat-card bg-info text-white"><h6>Produits</h6><h3><?= $stats['produits'] ?></h3></div></div>
            <div class="col-md col-6"><div class="stat-card bg-danger"><h6>Commandes</h6><h3><?= $stats['commandes'] ?></h3></div></div>
            </div>

            <div class="row g-4">
                <a href="validation_vendeurs.php" class="col-md-4 col-sm-6 text-decoration-none">
                    <div class="nav-card">
                        <i class="bi bi-person-check icon-box text-success"></i><h5>Valider Vendeurs</h5>
                        <?php if(count($demandes) > 0): ?>
                            <span class="badge rounded-pill bg-danger position-absolute top-0 end-0 m-3"><?= count($demandes) ?></span>
                        <?php endif; ?>
                    </div>
                </a>

                <a href="gestion_utilisateurs.php" class="col-md-4 col-sm-6 text-decoration-none">
                    <div class="nav-card"><i class="bi bi-people icon-box text-primary"></i><h5>Utilisateurs</h5></div>
                </a>

                <a href="statistiques_globales.php" class="col-md-4 col-sm-6 text-decoration-none">
                    <div class="nav-card"><i class="bi bi-graph-up icon-box text-info"></i><h5>Statistiques</h5></div>
                </a>

                <a href="Avis.php" class="col-lg-3 col-md-6 text-decoration-none">
               <div class="glass-card text-center">
               <i class="bi bi-chat-left-heart" style="font-size: 2rem; color: #FF6B9D;"></i>
               <h5 class="mt-2">Les Avis</h5>
               </div>
               </a>
				
				<a href="liste_boutiques.php" class="col-md-4 col-sm-6 text-decoration-none">
                 <div class="nav-card">
                  <i class="bi bi-shop icon-box text-warning"></i>
                  <h5>Voir les Boutiques</h5>
                 </div>
                </a>
				
				<!-- Carte de validation des preuves de vente -->
<a href="admin_validation_preuves.php" class="col-md-4 col-sm-6 text-decoration-none">
    <div class="nav-card">
        <i class="bi bi-shield-check icon-box text-danger"></i>
        <h5>Validation Preuves</h5>
    </div>
</a>

<!-- Carte de gestion des abonnements et notifications -->
<a href="admin_gestion_abonnes.php" class="col-md-4 col-sm-6 text-decoration-none">
    <div class="nav-card">
        <i class="bi bi-calendar-check icon-box text-info"></i>
        <h5>Abonnements & Notifs</h5>
    </div>
</a>

<!-- Carte de gestion des messages de support -->
<a href="admin_messages.php" class="col-md-4 col-sm-6 text-decoration-none">
    <div class="nav-card position-relative">
        <i class="bi bi-chat-dots icon-box text-pink" style="color: #e83e8c;"></i>
        <h5>Messages Support</h5>
    </div>
</a>

                <a href="profil.php" class="col-md-4 col-sm-6 text-decoration-none">
                    <div class="nav-card"><i class="bi bi-house icon-box text-dark"></i><h5>Retour site</h5></div>
                </a>
            </div> </div> </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>