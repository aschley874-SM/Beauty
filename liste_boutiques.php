<?php
session_start();
require_once "db.php";

// Sécurité
if (!isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: connexion.php");
    exit();
}

// Remplacez votre bloc $query par celui-ci :
try {
    $query = $pdo->query("SELECT b.*, u.nom, u.prenom 
                          FROM boutique b 
                          JOIN utilisateur u ON b.idUtilisateur = u.idUtilisateur");
    $boutiques = $query->fetchAll();
} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Boutiques - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
    .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }

    /* --- MEDIA QUERIES --- */
    @media (max-width: 992px) {
        .glass-card { padding: 25px; }
        h2 { font-size: 1.5rem; }
    }

    @media (max-width: 768px) {
        .container { padding-left: 10px; padding-right: 10px; }
        .table { font-size: 0.85rem; } /* Réduit la taille du texte sur mobile */
        .btn-sm { padding: 0.2rem 0.4rem; }
    }
</style>
</head>
<body class="p-3">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Boutiques Enregistrées 🛍️</h2>
                <a href="admin_dashboard.php" class="btn btn-outline-dark">Retour Dashboard</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Boutique</th>
                            <th>Vendeur</th>
                            <th>Date Création</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($boutiques) > 0): ?>
                            <?php foreach($boutiques as $b): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($b['nomBoutique']) ?></td>
                                <td><?= htmlspecialchars($b['prenom'] . ' ' . $b['nom']) ?></td>
                                <td><?= date('d/m/Y', strtotime($b['dateCreation'])) ?></td>
                                <td><a href="boutique.php?id=<?= $b['idUtilisateur'] ?>" class="btn btn-sm btn-outline-primary">Détails</a></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">Aucune boutique trouvée.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>