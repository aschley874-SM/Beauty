<?php
session_start();
require_once "db.php";

// Vérification Admin
if (!isset($_SESSION['idUtilisateur']) || !isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: connexion.php");
    exit();
}

// Logique de suppression
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM avis WHERE idAvis = ?")->execute([$id]);
    header("Location: Avis.php");
    exit();
}

// Récupération des avis
$avis = $pdo->query("SELECT a.*, p.nomProduit, u.nom, u.prenom 
                     FROM avis a 
                     JOIN produit p ON a.idProduit = p.idProduit 
                     JOIN utilisateur u ON a.idUtilisateur = u.idUtilisateur 
                     ORDER BY a.dateAvis DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Avis | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
        .table thead { background: #FF6B9D; color: white; }
        .btn-danger { border-radius: 15px; }
        
        @media (max-width: 768px) {
            .glass-card { padding: 20px; }
            h2 { font-size: 1.5rem; }
        }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="glass-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestion des Avis</h2>
            <a href="admin_dashboard.php" class="btn btn-secondary rounded-pill"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Utilisateur</th>
                        <th>Note</th>
                        <th>Commentaire</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($avis as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['nomProduit']) ?></td>
                        <td><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></td>
                        <td>
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="bi bi-star-fill <?= $i <= $a['note'] ? 'text-warning' : 'text-secondary' ?>"></i>
                            <?php endfor; ?>
                        </td>
                        <td><?= htmlspecialchars($a['commentaire']) ?></td>
                        <td><?= date("d/m/Y", strtotime($a['dateAvis'])) ?></td>
                        <td>
                            <a href="?delete=<?= $a['idAvis'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet avis ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>