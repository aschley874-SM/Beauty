<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['idUtilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// Récupérer les commandes de l'utilisateur pour le menu déroulant
$stmt = $pdo->prepare("SELECT idCommande FROM commande WHERE idAcheteur = ?");
$stmt->execute([$_SESSION['idUtilisateur']]);
$mesCommandes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Support & Contact - Ashley Library</title>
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
            background: rgba(255, 255, 255, 0.8); 
            backdrop-filter: blur(15px); 
            border-radius: 30px; 
            padding: 40px; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.1); 
        }

        /* --- Personnalisation Thème Rose --- */
        h2 { 
            color: #e83e8c; 
        }
        .btn-dark {
            background-color: #e83e8c; 
            border-color: #e83e8c;
        }
        .btn-dark:hover {
            background-color: #d63384;
            border-color: #d63384;
        }

        /* Style du bouton retour personnalisé */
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

        @media (max-width: 768px) { 
            .glass-card { padding: 20px; border-radius: 20px; } 
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="glass-card col-md-8 mx-auto">
        
        <!-- Bouton Retour -->
        <a href="profil.php" class="btn-retour mb-4">
            <i class="bi bi-arrow-left"></i> Retour
        </a>

        <h2 class="fw-bold mb-4">Support & Contact</h2>

        <!-- Message de confirmation -->
        <?php if (isset($_SESSION['message_envoye'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['message_envoye']; unset($_SESSION['message_envoye']); ?>
            </div>
        <?php endif; ?>

        <form action="traitement_message.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-semibold">Type de message</label>
                <select name="typeMessage" id="typeMessage" class="form-select" onchange="toggleCommande()">
                    <option value="Classique">Message Classique</option>
                    <option value="Commande">À propos d'une commande</option>
                </select>
            </div>

            <div id="blocCommande" class="mb-3 d-none">
                <label class="form-label fw-semibold">Sélectionnez votre commande</label>
                <select name="idCommande" class="form-select mb-2">
                    <?php foreach($mesCommandes as $c): ?>
                        <option value="<?= $c['idCommande'] ?>">Commande #<?= $c['idCommande'] ?></option>
                    <?php endforeach; ?>
                </select>
                
                <label class="form-label fw-semibold mt-2">Preuve (photo/capture)</label>
                <input type="file" name="preuve" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Votre message</label>
                <textarea name="contenu" class="form-control" rows="5" required></textarea>
            </div>
            
            <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">Envoyer le message</button>
        </form>
    </div>
</div>

<script>
function toggleCommande() {
    const type = document.getElementById('typeMessage').value;
    const bloc = document.getElementById('blocCommande');
    bloc.classList.toggle('d-none', type !== 'Commande');
}
</script>

</body>
</html>