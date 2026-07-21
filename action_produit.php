<?php
session_start();
require_once "db.php";

// 1. Sécurité : Vérifier que le vendeur est connecté
if (!isset($_SESSION['idUtilisateur']) || $_SESSION['typeCompte'] !== 'Vendeur') {
    header("Location: connexion.php");
    exit();
}

$action = $_GET['action'] ?? '';
$idProduit = (int)($_GET['id'] ?? 0);
$idVendeur = $_SESSION['idUtilisateur'];

if ($action === 'supprimer' && $idProduit > 0) {

    $stmt = $pdo->prepare("
        DELETE p
        FROM produit p
        JOIN boutique b ON p.idBoutique = b.idBoutique
        WHERE p.idProduit = ?
        AND b.idUtilisateur = ?
    ");

    $stmt->execute([$idProduit, $idVendeur]);

    if ($stmt->rowCount() == 0) {
        die("Produit introuvable ou vous n'avez pas l'autorisation de le supprimer.");
    }
}
// 3. Retour à la liste des produits
header("Location: mes_produits.php");
exit();
?>