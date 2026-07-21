<?php
session_start();
require_once "db.php";

// Sécurité : Vérifier si Admin
if (!isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    exit("Accès non autorisé.");
}

$idCommande = (int)$_GET['id'];
$action = $_GET['action'];

if ($action === 'confirmer') {
    // 1. Confirmer la preuve
    $stmt = $pdo->prepare("UPDATE commande SET statutConfirmation = 'Confirme' WHERE idCommande = ?");
    $stmt->execute([$idCommande]);
    
} elseif ($action === 'refuser') {
    // 1. Rétrograder le vendeur en acheteur
    // On doit récupérer l'id du vendeur via la boutique et le produit de la commande
    $stmt = $pdo->prepare("SELECT b.idUtilisateur 
                           FROM commande c 
                           JOIN produit p ON c.idProduit = p.idProduit 
                           JOIN boutique b ON p.idBoutique = b.idBoutique 
                           WHERE c.idCommande = ?");
    $stmt->execute([$idCommande]);
    $idVendeur = $stmt->fetchColumn();

    if ($idVendeur) {
        // 2. Rétrograder l'utilisateur en Acheteur
        $updateUser = $pdo->prepare("UPDATE utilisateur SET typeCompte = 'Acheteur' WHERE idUtilisateur = ?");
        $updateUser->execute([$idVendeur]);

        // 3. Notifier le vendeur
        $msg = "Votre preuve a été refusée. Vous avez été rétrogradé en mode Acheteur.";
        // On ajoute le type 'Individuel' comme convenu précédemment
        $notif = $pdo->prepare("INSERT INTO notifications (idVendeur, type, message) VALUES (?, 'Individuel', ?)");
        $notif->execute([$idVendeur, $msg]);
    }

    // 4. Marquer la commande comme contestée
    $stmt = $pdo->prepare("UPDATE commande SET statutConfirmation = 'Conteste' WHERE idCommande = ?");
    $stmt->execute([$idCommande]);
}

header("Location: admin_validation_preuves.php");
exit();
?>