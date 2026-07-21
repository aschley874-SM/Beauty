<?php
session_start();
require_once "db.php";

// Sécurité Admin
if (!isset($_SESSION['idUtilisateur']) || !isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    header("Location: connexion.php");
    exit();
}

// Récupération de tous les messages avec les infos de l'expéditeur et de la commande (si liée)
$sql = "SELECT m.*, 
               u.nom AS nomExpediteur, u.prenom AS prénomExpediteur, u.email AS emailExpediteur,
               c.idCommande, c.statutConfirmation
        FROM message m
        JOIN utilisateur u ON m.idExpediteur = u.idUtilisateur
        LEFT JOIN commande c ON m.idCommande = c.idCommande
        ORDER BY m.dateEnvoi DESC";
$messages = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messages Support - Administration</title>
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
        h2 { font-weight: 800; color: #e83e8c; }
        
        /* Bouton Retour rose */
        .btn-retour {
            display: inline-flex;
            align-items: center;
            padding: 8px 20px;
            background-color: #ffffff;
            color: #e83e8c;
            border: 2px solid #e83e8c;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-retour:hover {
            background-color: #e83e8c;
            color: #ffffff;
            transform: translateX(-5px);
        }

        /* Fix modal Bootstrap */
        .modal-backdrop { display: none !important; }
        .modal { pointer-events: none; }
        .modal-dialog { pointer-events: auto; }

        @media (max-width: 768px) { 
            .glass-card { padding: 20px; border-radius: 20px; } 
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="glass-card">
        <a href="admin_dashboard.php" class="btn-retour mb-4">
            <i class="bi bi-arrow-left"></i> Retour Dashboard
        </a>
        
        <h2 class="mb-4">Boîte de Réception - Support</h2>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Expéditeur</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr><td colspan="4" class="text-center text-muted">Aucun message pour le moment.</td></tr>
                    <?php else: ?>
                        <?php foreach($messages as $m): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($m['prénomExpediteur'] . ' ' . $m['nomExpediteur']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($m['emailExpediteur']) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-<?= $m['typeMessage'] === 'Commande' ? 'warning text-dark' : 'secondary' ?>">
                                    <?= htmlspecialchars($m['typeMessage']) ?>
                                    <?= $m['idCommande'] ? ' (#' . $m['idCommande'] . ')' : '' ?>
                                </span>
                            </td>
                            <td><small><?= htmlspecialchars($m['dateEnvoi']) ?></small></td>
                            <td class="text-end">
                                <!-- Bouton pour ouvrir la modale -->
                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#msgModal<?= $m['idMessage'] ?>">
                                    <i class="bi bi-eye"></i> Voir message
                                </button>
                            </td>
                        </tr>

                        <!-- Fenêtre Modale pour chaque message -->
                        <div class="modal fade" id="msgModal<?= $m['idMessage'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content shadow-lg" style="background: rgba(255,255,255,0.98); border-radius: 20px;">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-bold text-dark">
                                            Message de <?= htmlspecialchars($m['prénomExpediteur'] . ' ' . $m['nomExpediteur']) ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <span class="badge bg-light text-dark border">Envoyé le : <?= $m['dateEnvoi'] ?></span>
                                            <?php if ($m['typeMessage'] === 'Commande'): ?>
                                                <span class="badge bg-info text-dark">Lié à la Commande #<?= $m['idCommande'] ?></span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="p-3 bg-light rounded-3 mb-3 border">
                                            <label class="fw-bold small text-muted d-block mb-1">Contenu du message :</label>
                                            <p class="m-0" style="white-space: pre-line;"><?= htmlspecialchars($m['contenu']) ?></p>
                                        </div>

                                        <?php if (!empty($m['preuve'])): ?>
                                            <div class="text-center mt-3">
                                                <label class="fw-bold small text-muted d-block mb-2">Preuve jointe par l'utilisateur :</label>
                                                <img src="<?= htmlspecialchars($m['preuve']) ?>" class="img-fluid rounded border shadow-sm" style="max-height: 400px; width: auto;">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>