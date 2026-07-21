<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idBoutique = $_POST['idBoutique'];
    $message = htmlspecialchars($_POST['message']);
    
    // 1. Supprimer l'ancienne annonce pour n'en garder qu'une
    $pdo->prepare("DELETE FROM annonce_boutique WHERE idBoutique = ?")->execute([$idBoutique]);
    
    // 2. Insérer la nouvelle
    $dateFin = date('Y-m-d H:i:s', strtotime('+3 minutes'));
    $stmt = $pdo->prepare("INSERT INTO annonce_boutique (idBoutique, message, date_fin) VALUES (?, ?, ?)");
    $stmt->execute([$idBoutique, $message, $dateFin]);

    header("Location: dashboard_vendeur.php?success=1");
    exit();
}