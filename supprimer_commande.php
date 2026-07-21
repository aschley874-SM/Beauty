<?php
session_start();
require_once "db.php";

// Vérification sécurité Admin
if (!isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    exit("Accès refusé.");
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Suppression de la commande
    $stmt = $pdo->prepare("DELETE FROM commande WHERE idCommande = ?");
    $stmt->execute([$id]);
    
    header("Location:admin_validation_preuves.php?supprime=1");
    exit();
}
?>