<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "db.php";

if (!isset($_SESSION['idUtilisateur']) || !isset($_GET['id'])) {
    header("Location: connexion.php");
    exit();
}

$idProduit = (int)$_GET['id'];
$idAcheteur = $_SESSION['idUtilisateur'];

$stmt = $pdo->prepare("
    SELECT p.nomProduit, p.prix, b.whatsapp, b.idUtilisateur 
    FROM produit p 
    JOIN boutique b ON p.idBoutique = b.idBoutique 
    WHERE p.idProduit = ?
");
$stmt->execute([$idProduit]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($data) {
    try {
        // Démarrer une transaction pour garantir que tout est bien enregistré
        $pdo->beginTransaction();

        // 2. Insertion dans commande
        // 2. Insertion dans commande
// Assurez-vous que le nom ici est strictement identique à votre base de données
$stmtCmd = $pdo->prepare("INSERT INTO commande (dateCommande, statutCommande, montantTotal, idAcheteur, idProduit) 
                          VALUES (NOW(), 'En attente', ?, ?, ?)");

// ATTENTION : vérifiez bien l'ordre des paramètres ici
$stmtCmd->execute([$data['prix'], $idAcheteur, $idProduit]);
        $idCommande = $pdo->lastInsertId();

        // 3. Insertion dans detail_commande
        $stmtDet = $pdo->prepare("INSERT INTO detail_commande (quantite, prixUnitaire, idCommande, idProduit) 
                                  VALUES (1, ?, ?, ?)");
        $stmtDet->execute([$data['prix'], $idCommande, $idProduit]);
        
        // 4. Notification au vendeur
        $msgNotif = "Nouvelle commande reçue ! Produit : " . $data['nomProduit'] . " (" . $data['prix'] . " F).";
        $stmtNotif = $pdo->prepare("INSERT INTO notifications (idVendeur, message, estLu) VALUES (?, ?, 0)");
        $stmtNotif->execute([$data['idUtilisateur'], $msgNotif]);

        // Valider la transaction
        $pdo->commit();

        // 5. Redirection WhatsApp
        $message = "Bonjour, je suis intéressé par : " . $data['nomProduit'] . " au prix de " . $data['prix'] . " F.";
        $urlWhatsApp = "https://wa.me/" . preg_replace('/\D/', '', $data['whatsapp']) . "?text=" . urlencode($message);

        header("Location: $urlWhatsApp");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erreur lors de la commande : " . $e->getMessage());
    }
} else {
    die("Produit introuvable.");
}
?>