<?php
session_start();
require_once "db.php";

// 1. Vérification de base (session)
if (!isset($_SESSION['idUtilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// 2. Logique Admin : si l'admin demande un ID spécifique, on l'utilise
$idUser = $_SESSION['idUtilisateur']; // Par défaut, le profil connecté
if (isset($_GET['id']) && $_SESSION['typeCompte'] === 'Admin') {
    $idUser = (int)$_GET['id']; // On force l'ID de l'URL pour l'admin
}

// 3. Récupération des données utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE idUtilisateur = ?");
$stmt->execute([$idUser]);
$user = $stmt->fetch();

// 4. Sécurité : si l'ID dans l'URL n'existe pas
if (!$user) {
    die("Utilisateur introuvable.");
}

// 5. Logique de suspension (seulement pour le profil de l'utilisateur lui-même)
// Si c'est l'admin qui regarde, on ne le déconnecte pas, on lui laisse voir le profil suspendu.
if ($user['idUtilisateur'] == $_SESSION['idUtilisateur'] && $user['statutCompte'] === 'Suspendu') {
    session_destroy();
    header("Location: connexion.php?error=compte_suspendu");
    exit();
}

// --- LOGIQUE D'ABONNEMENT ---
$subInfo = null;
if ($user['typeCompte'] === 'Vendeur') {
    // On récupère le dernier abonnement valide
    $checkSub = $pdo->prepare("SELECT * FROM abonnement_vendeur 
                               WHERE idUtilisateur = ? 
                               ORDER BY dateFin DESC LIMIT 1");
    $checkSub->execute([$idUser]);
    $subInfo = $checkSub->fetch();

    $now = time();
    $dateFin = $subInfo ? strtotime($subInfo['dateFin']) : 0;

    // Condition de rétrogradation : 
    // Si pas d'abonnement trouvé OU si la date actuelle dépasse la date de fin
    if (!$subInfo || $dateFin < $now) {
        $pdo->prepare("UPDATE utilisateur SET typeCompte = 'Acheteur' WHERE idUtilisateur = ?")->execute([$idUser]);
        $user['typeCompte'] = 'Acheteur';
        $subInfo = null;
    }
}

$nomComplet = htmlspecialchars(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));
$dateInsc = date("d/m/Y", strtotime($user['dateInscription']));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
        .nav-link { color: #555; font-weight: 600; padding: 15px; border-radius: 15px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: #FF6B9D; color: white; }
        @media (max-width: 992px) { .glass-card { padding: 25px; } .col-md-3 { border-right: none !important; border-bottom: 1px solid rgba(0,0,0,0.1); margin-bottom: 20px; } .nav { flex-direction: row !important; justify-content: space-around; } }
    </style>
</head>
<body class="p-4">
<?php if ($user['statutCompte'] === 'Suspendu'): ?>
    <div class="alert alert-danger">Votre compte a été suspendu. Veuillez contacter l'administration.</div>
<?php else: ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 glass-card">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="fw-bold">Mon Profil</h2>
                <img src="images/12 (2).PNG" width="70" alt="Logo">
            </div>
<?php if ($_SESSION['typeCompte'] === 'Admin' && $idUser !== $_SESSION['idUtilisateur']): ?>
    <a href="gestion_utilisateurs.php" class="btn btn-outline-secondary mb-3">← Retour à la liste</a>
<?php endif; ?>
            <div class="row">
                <div class="col-md-3 border-end">
                 <nav class="nav flex-column">
                  <a class="nav-link active" href="profil.php"><i class="bi bi-person"></i> Mes infos</a>
                  <a class="nav-link" href="commandes.php"><i class="bi bi-bag"></i> Mes commandes</a>
                  <a class="nav-link" href="favoris.php"><i class="bi bi-heart"></i> Mes favoris</a>
				  <a class="nav-link" href="support.php"><i class="bi bi-chat-dots"></i> Support / Contact</a>
                 <hr>
                 <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
                 </nav>
                </div>

                <div class="col-md-9 px-md-5">
                    <h4 class="fw-bold">Bonjour, <?= $nomComplet ?></h4>
                    <small class="text-muted mb-4 d-block">Membre depuis le <?= $dateInsc ?></small>

                    <?php if ($user['typeCompte'] === 'Admin'): ?>
                        <div class="alert alert-dark text-center">
                            <h5 class="fw-bold">Espace Administration 🛡️</h5>
                            <a href="admin_dashboard.php" class="btn btn-warning rounded-pill">Accéder au Dashboard</a>
                        </div>

                    <?php elseif ($user['typeCompte'] === 'Vendeur'): ?>
                        <div class="card p-4 border-0 shadow-sm rounded-4 text-center">
                            <h5 class="fw-bold text-primary">Vous êtes un Vendeur ✨</h5>
                            <?php if ($subInfo): ?>
                                <p class="text-muted">Abonnement actif jusqu'au : <strong><?= date("d/m/Y", strtotime($subInfo['dateFin'])) ?></strong></p>
                                <?php if ((strtotime($subInfo['dateFin']) - time()) < (7 * 86400)): ?>
                                    <div class="alert alert-warning">Votre abonnement expire bientôt !</div>
                                <?php endif; ?>
                            <?php endif; ?>
                            <div class="mt-3">
                                <a href="dashboard_vendeur.php" class="btn btn-primary rounded-pill">Mon Dashboard</a>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="card p-4 border-0 shadow-sm rounded-4 text-center bg-light">
                            <h5 class="fw-bold">Vous souhaitez vendre ? 🚀</h5>
                            <p class="text-muted">Rejoignez notre communauté de vendeurs.</p>
                            <a href="devenir_vendeur.php" class="btn btn-success rounded-pill">Devenir Vendeur</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
</body>
</html>