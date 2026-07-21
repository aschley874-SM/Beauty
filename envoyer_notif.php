<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['typeCompte']) || $_SESSION['typeCompte'] !== 'Admin') {
    exit("Accès non autorisé.");
}

$idVendeur = (int)$_GET['id'];
$typeNotif = $_GET['type']; // 'rappel'

if ($typeNotif === 'rappel') {
    $message = "Attention : Votre commande est en attente de preuve. Veuillez l'envoyer rapidement, sinon vous risquez de repasser en mode Acheteur.";
    
    // Ajout de la colonne 'type' dans l'insertion
    $stmt = $pdo->prepare("INSERT INTO notifications (idVendeur, type, message) VALUES (?, 'Individuel', ?)");
    $stmt->execute([$idVendeur, $message]);
    
    $_SESSION['message'] = "Rappel envoyé avec succès.";
}

header("Location: admin_validation_preuves.php");
exit();
?>