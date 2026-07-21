<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['idUtilisateur']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard_vendeur.php");
    exit();
}

$idCommande = (int)$_POST['idCommande'];

// 1. Vérification du fichier
if (isset($_FILES['preuve']) && $_FILES['preuve']['error'] === 0) {
    $dossier = 'preuves/';
    
    // Créer le dossier s'il n'existe pas
    if (!is_dir($dossier)) {
        mkdir($dossier, 0777, true);
    }

    $extension = pathinfo($_FILES['preuve']['name'], PATHINFO_EXTENSION);
    $nouveauNom = 'preuve_' . $idCommande . '_' . time() . '.' . $extension;
    $cheminFinal = $dossier . $nouveauNom;

    // 2. Upload de l'image
    if (move_uploaded_file($_FILES['preuve']['tmp_name'], $cheminFinal)) {
        
        // 3. Mise à jour de la base de données
        $stmt = $pdo->prepare("UPDATE commande SET preuveVendeur = ?, statutConfirmation = 'Confirme' WHERE idCommande = ?");
        $stmt->execute([$cheminFinal, $idCommande]);

        $_SESSION['message'] = "Preuve envoyée avec succès !";
    } else {
        $_SESSION['erreur'] = "Erreur lors de l'enregistrement de l'image.";
    }
} else {
    $_SESSION['erreur'] = "Veuillez sélectionner une image valide.";
}

header("Location: commandes_vendeur.php");
exit();
?>