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

$idUser = $_SESSION['idUtilisateur'];
$dossier = "Boutique/"; // Ton dossier spécifié

// 1. Récupération des données actuelles
$stmt = $pdo->prepare("SELECT * FROM boutique WHERE idUtilisateur = ?");
$stmt->execute([$idUser]);
$boutique = $stmt->fetch();

// 2. Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Gestion des images
    $logoPath = $boutique['logo'] ?? null;
    $couvPath = $boutique['imageCouverture'] ?? null;

    if (!empty($_FILES['logo']['name'])) {
        $logoPath = $dossier . time() . "_" . basename($_FILES['logo']['name']);
        move_uploaded_file($_FILES['logo']['tmp_name'], $logoPath);
    }

    if (!empty($_FILES['imageCouverture']['name'])) {
        $couvPath = $dossier . time() . "_" . basename($_FILES['imageCouverture']['name']);
        move_uploaded_file($_FILES['imageCouverture']['tmp_name'], $couvPath);
    }

    // 3. Insertion ou Mise à jour
    if ($boutique) {
    // Ordre : nom, desc, whatsapp, fb, insta, tel, web, logo, couv, ville, quartier, adresse, idUser
    $sql = "UPDATE boutique SET nomBoutique = ?, description = ?, whatsapp = ?, facebook = ?, instagram = ?, telephone = ?, siteWeb = ?, logo = ?, imageCouverture = ?, ville = ?, quartier = ?, adresse = ? WHERE idUtilisateur = ?";
    $params = [
        $_POST['nomBoutique'], $_POST['description'], $_POST['whatsapp'], $_POST['facebook'], 
        $_POST['instagram'], $_POST['telephone'], $_POST['siteWeb'], $logoPath, $couvPath, 
        $_POST['ville'], $_POST['quartier'], $_POST['adresse'], $idUser
    ];
} else {
    // Ordre : nom, desc, whatsapp, fb, insta, tel, web, logo, couv, ville, quartier, adresse, idUser
    $sql = "INSERT INTO boutique (nomBoutique, description, whatsapp, facebook, instagram, telephone, siteWeb, logo, imageCouverture, ville, quartier, adresse, idUtilisateur) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $params = [
        $_POST['nomBoutique'], $_POST['description'], $_POST['whatsapp'], $_POST['facebook'], 
        $_POST['instagram'], $_POST['telephone'], $_POST['siteWeb'], $logoPath, $couvPath, 
        $_POST['ville'], $_POST['quartier'], $_POST['adresse'], $idUser
    ];
}
    
    $pdo->prepare($sql)->execute($params);
    
    // Redirection propre
    header("Location: boutique.php?id=" . $idUser);
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier ma boutique — True Beauty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: url('images/7.PNG') no-repeat center center fixed; background-size: cover; min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
        .form-control { border-radius: 12px; border: 1px solid #ddd; padding: 12px; }
        
        /* Media Queries pour le responsive */
        @media (max-width: 768px) {
            .glass-card { padding: 20px; border-radius: 20px; }
        }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="glass-card">
                <h2 class="fw-bold mb-4 text-center">Modifier ma boutique</h2>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="fw-bold">Nom de la boutique</label>
                            <input type="text" name="nomBoutique" class="form-control" value="<?= htmlspecialchars($boutique['nomBoutique'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($boutique['description'] ?? '') ?></textarea>
                        </div>
                        
					  <div class="row">
                         <div class="col-md-4 mb-3">
                          <label class="fw-bold">Ville</label>
                           <input type="text" name="ville" class="form-control" value="<?= htmlspecialchars($boutique['ville'] ?? '') ?>">
                         </div>
                        <div class="col-md-4 mb-3">
                         <label class="fw-bold">Quartier</label>
                         <input type="text" name="quartier" class="form-control" value="<?= htmlspecialchars($boutique['quartier'] ?? '') ?>">
                        </div>
                      <div class="col-md-4 mb-3">
                      <label class="fw-bold">Adresse précise</label>
                      <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($boutique['adresse'] ?? '') ?>">
                      </div>
                      </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Logo (Image)</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Couverture (Image)</label>
                            <input type="file" name="imageCouverture" class="form-control" accept="image/*">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">WhatsApp</label>
                            <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($boutique['whatsapp'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($boutique['telephone'] ?? '') ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Lien Facebook</label>
                            <input type="url" name="facebook" class="form-control" value="<?= htmlspecialchars($boutique['facebook'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Lien Instagram</label>
                            <input type="url" name="instagram" class="form-control" value="<?= htmlspecialchars($boutique['instagram'] ?? '') ?>">
                        </div>
						<div class="col-md-12 mb-3">
                          <label class="fw-bold">Site Web</label>
                          <input type="url" name="siteWeb" class="form-control" value="<?= htmlspecialchars($boutique['siteWeb'] ?? '') ?>" placeholder="https://www.mon-site.com">
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-dark btn-lg rounded-pill">Enregistrer les modifications</button>
                        <a href="javascript:history.back()" class="btn btn-link text-secondary mt-2">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
 </body>
</html>