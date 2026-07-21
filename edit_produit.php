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

$idProduit = (int)$_GET['id'];
$idUser = $_SESSION['idUtilisateur'];

$stmt = $pdo->prepare("
    SELECT p.* FROM produit p 
    JOIN boutique b ON p.idBoutique = b.idBoutique 
    WHERE p.idProduit = ? AND b.idUtilisateur = ?
");
$stmt->execute([$idProduit, $idUser]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) { 
    die("Produit introuvable ou accès non autorisé."); 
}

// 2. Récupérer les catégories autorisées via la table de liaison
$stmtCat = $pdo->prepare("
    SELECT c.idCategorie, c.nomCategorie 
    FROM categorie c
    JOIN vendeur_categorie vc ON c.idCategorie = vc.idCategorie
    WHERE vc.idUtilisateur = ?
");
$stmtCat->execute([$idUser]);
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

// Créer une liste simple pour la vérification de sécurité
$idsAutorisesArray = array_column($categories, 'idCategorie');

// Récupérer les images additionnelles
$listImages = $pdo->prepare("SELECT * FROM image_produit WHERE idProduit = ?");
$listImages->execute([$idProduit]);
$listImages = $listImages->fetchAll();

// 3. Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();
        
        $idCategorieChoisie = (int)$_POST['idCategorie'];
        
        // Sécurité : Vérifier si la catégorie choisie est bien autorisée pour ce vendeur
        if (!in_array($idCategorieChoisie, $idsAutorisesArray)) {
            throw new Exception("Vous n'êtes pas autorisé à modifier ce produit vers cette catégorie.");
        }

        // A. Suppression d'images
        if (!empty($_POST['supprimer_images'])) {
            foreach ($_POST['supprimer_images'] as $idImage) {
                $stmtImg = $pdo->prepare("SELECT image FROM image_produit WHERE idImage = ? AND idProduit = ?");
                $stmtImg->execute([(int)$idImage, $idProduit]);
                $imageASupprimer = $stmtImg->fetchColumn();

                if ($imageASupprimer && file_exists($imageASupprimer)) {
                    unlink($imageASupprimer);
                }
                $pdo->prepare("DELETE FROM image_produit WHERE idImage = ? AND idProduit = ?")
                    ->execute([(int)$idImage, $idProduit]);
            }
        }

        // B. Ajout de nouvelles images
        if (!empty($_FILES['imagesAdditionnelles']['name'][0])) {
            foreach ($_FILES['imagesAdditionnelles']['tmp_name'] as $key => $tmpName) {
                if (!empty($tmpName)) {
                    $nomUnique = "Boutique/" . time() . "_" . $key . "_" . basename($_FILES['imagesAdditionnelles']['name'][$key]);
                    if (move_uploaded_file($tmpName, $nomUnique)) {
                        $pdo->prepare("INSERT INTO image_produit (idProduit, image) VALUES (?, ?)")
                            ->execute([$idProduit, $nomUnique]);
                    }
                }
            }
        }

        // C. Mise à jour produit
        $imgName = $produit['imagePrincipale'];
        if (!empty($_FILES['imagePrincipale']['name'])) {
            $imgName = "Boutique/" . time() . "_" . basename($_FILES['imagePrincipale']['name']);
            move_uploaded_file($_FILES['imagePrincipale']['tmp_name'], $imgName);
        }

        $sql = "UPDATE produit SET nomProduit = ?, description = ?, prix = ?, stock = ?, imagePrincipale = ?, idCategorie = ? WHERE idProduit = ?";
        $pdo->prepare($sql)->execute([
            $_POST['nomProduit'], $_POST['description'], $_POST['prix'], 
            $_POST['stock'], $imgName, $idCategorieChoisie, $idProduit
        ]);

        $pdo->commit();
        header("Location: boutique.php?id=" . $idUser);
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erreur lors de la mise à jour : " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le produit</title>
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
        <div class="col-lg-7 glass-card">
            <h2 class="fw-bold mb-4">Modifier le produit</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="fw-bold">Nom du produit</label>
                    <input type="text" name="nomProduit" class="form-control" value="<?= htmlspecialchars($produit['nomProduit']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Catégorie</label>
                    <select name="idCategorie" class="form-select" required>
                   <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['idCategorie'] ?>" <?= ($cat['idCategorie'] == $produit['idCategorie']) ? 'selected' : '' ?>>
                   <?= htmlspecialchars($cat['nomCategorie']) ?>
                  </option>
                  <?php endforeach; ?>
                 </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Prix</label>
                        <input type="number" name="prix" class="form-control" value="<?= $produit['prix'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Stock</label>
                        <input type="number" name="stock" class="form-control" value="<?= $produit['stock'] ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Image principale</label><br>
                    <img src="<?= htmlspecialchars($produit['imagePrincipale']) ?>" width="100" class="rounded mb-2">
                    <input type="file" name="imagePrincipale" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Galerie photos</label>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <?php foreach ($listImages as $img): ?>
                            <div class="position-relative">
                                <img src="<?= htmlspecialchars($img['image']) ?>" width="80" height="80" class="rounded object-fit-cover border">
                                <input type="checkbox" name="supprimer_images[]" value="<?= $img['idImage'] ?>" class="position-absolute top-0 start-0 m-1">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <small class="text-muted">Cochez les images pour les supprimer.</small>
                    <input type="file" name="imagesAdditionnelles[]" class="form-control mt-2" multiple>
                </div>

                <div class="mb-4">
                    <label class="fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($produit['description']) ?></textarea>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-dark btn-lg rounded-pill">Sauvegarder les modifications</button>
                    <button type="button" class="btn btn-link text-muted mt-2" onclick="history.back();">
                     Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        // Sélection des champs
        const prix = document.querySelector('input[name="prix"]').value;
        const stock = document.querySelector('input[name="stock"]').value;
        
        let erreurs = [];

        // Validation logique
        if (parseFloat(prix) <= 0) {
            erreurs.push("- Le prix doit être strictement supérieur à 0.");
        }
        
        if (parseInt(stock) < 0) {
            erreurs.push("- Le stock ne peut pas être un nombre négatif.");
        }

        // Si des erreurs existent, on bloque l'envoi
        if (erreurs.length > 0) {
            e.preventDefault(); 
            alert("Veuillez corriger les erreurs suivantes :\n\n" + erreurs.join("\n"));
        }
    });
</script>
</body>
</html>