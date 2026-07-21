<?php
session_start();
require_once "db.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- SÉCURITÉ ---
if (!isset($_SESSION['idUtilisateur']) || $_SESSION['typeCompte'] !== 'Vendeur') {
    header("Location: connexion.php");
    exit();
}

// Récupérer l'idBoutique du vendeur connecté
$stmtBoutique = $pdo->prepare("SELECT idBoutique FROM boutique WHERE idUtilisateur = ?");
$stmtBoutique->execute([$_SESSION['idUtilisateur']]);
$boutique = $stmtBoutique->fetch();

if (!$boutique) {
    die("Erreur : Vous n'avez pas de boutique enregistrée.");
}
$idBoutique = $boutique['idBoutique'];

// 1. Récupérer les catégories autorisées via la table de liaison
$stmtUser = $pdo->prepare("
    SELECT c.idCategorie, c.nomCategorie 
    FROM categorie c
    JOIN vendeur_categorie vc ON c.idCategorie = vc.idCategorie
    WHERE vc.idUtilisateur = ?
");
$stmtUser->execute([$_SESSION['idUtilisateur']]);
$categories = $stmtUser->fetchAll(PDO::FETCH_ASSOC);

// On crée un tableau simple avec les IDs autorisés pour la vérification de sécurité
$idsAutorisesArray = array_column($categories, 'idCategorie');

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idCategorieChoisie = (int)$_POST['idCategorie'];
    
    // Vérification de sécurité
    if (!in_array($idCategorieChoisie, $idsAutorisesArray)) {
        die("Erreur de sécurité : Vous n'êtes pas autorisé à publier dans cette catégorie.");
    }

    // 1. Upload image principale
    $dossier = "Boutique/";
    if (!is_dir($dossier)) { mkdir($dossier, 0777, true); }
    
    $imgName = time() . "_" . basename($_FILES['imagePrincipale']['name']);
    move_uploaded_file($_FILES['imagePrincipale']['tmp_name'], $dossier . $imgName);

    // Modifiez la requête et le tableau execute
$sql = "INSERT INTO produit (nomProduit, description, prix, stock, imagePrincipale, idCategorie, idBoutique) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    $_POST['nomProduit'], 
    $_POST['description'], 
    $_POST['prix'], 
    $_POST['stock'], 
    $dossier . $imgName, 
    $idCategorieChoisie, 
    $idBoutique // On utilise maintenant l'ID de la boutique récupéré
]);
    
    $idProduit = $pdo->lastInsertId();

    // 3. Gestion des images additionnelles
    if (isset($_FILES['imagesAdditionnelles'])) {
        foreach ($_FILES['imagesAdditionnelles']['tmp_name'] as $key => $tmpName) {
            if (!empty($tmpName)) {
                $nomUnique = time() . "_" . $key . "_" . basename($_FILES['imagesAdditionnelles']['name'][$key]);
                if (move_uploaded_file($tmpName, $dossier . $nomUnique)) {
                    $pdo->prepare("INSERT INTO image_produit (idProduit, image) VALUES (?, ?)")
                        ->execute([$idProduit, $dossier . $nomUnique]);
                }
            }
        }
    }

    header("Location: boutique.php?id=" . $_SESSION['idUtilisateur']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .form-control { border-radius: 12px; padding: 12px; }
        
        /* Media Queries */
        @media (max-width: 768px) {
            .glass-card { padding: 25px; border-radius: 20px; }
            h2 { font-size: 1.5rem; }
        }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="glass-card">
                <h2 class="fw-bold mb-4 text-center" style="color: #FF6B9D;">Ajouter un nouveau produit</h2>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="fw-bold">Nom du produit</label>
                        <input type="text" name="nomProduit" class="form-control" required>
                    </div>

                    <select name="idCategorie" class="form-select" required>
                   <?php if (empty($categories)): ?>
                    <option value="" disabled selected>Aucune catégorie autorisée. Veuillez contacter l'admin.</option>
                   <?php else: ?>
        <option value="" disabled <?= !isset($_POST['idCategorie']) ? 'selected' : '' ?>>Choisir une catégorie...</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['idCategorie'] ?>" 
                <?= (isset($_POST['idCategorie']) && $_POST['idCategorie'] == $cat['idCategorie']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['nomCategorie']) ?>
            </option>
        <?php endforeach; ?>
    <?php endif; ?>
</select>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Prix (F CFA)</label>
                            <input type="number" name="prix" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Stock</label>
                            <input type="number" name="stock" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Image principale</label>
                        <input type="file" name="imagePrincipale" class="form-control" accept="image/*" required>
                    </div>
					 
					<div class="mb-3">
                       <label class="fw-bold">Autres images (optionnel)</label>
                       <input type="file" name="imagesAdditionnelles[]" class="form-control" accept="image/*" multiple>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="d-grid mt-3">
                     <button type="submit" class="btn btn-dark btn-lg rounded-pill">Publier le produit</button>
                     <a href="javascript:history.back()" class="btn btn-link text-muted mt-2 text-decoration-none">
                     <i class="bi bi-x-circle"></i> Annuler et retourner
                     </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const prix = document.querySelector('input[name="prix"]').value;
        const stock = document.querySelector('input[name="stock"]').value;
        
        let erreurs = [];

        if (parseFloat(prix) <= 0) {
            erreurs.push("Le prix doit être supérieur à 0.");
        }
        
        if (parseInt(stock) < 0) {
            erreurs.push("Le stock ne peut pas être négatif.");
        }

        if (erreurs.length > 0) {
            e.preventDefault(); // On bloque l'envoi du formulaire
            alert("Erreur :\n" + erreurs.join("\n"));
        }
    });
</script>
</body>
</html>