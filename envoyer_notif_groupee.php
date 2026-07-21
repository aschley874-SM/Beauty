<?php
session_start();
require_once "db.php";

$idVendeur = (int)$_POST['idVendeur'];
$message = $_POST['message'];

if ($idVendeur === 0) {
    // Envoi Global : type = 'Global'
    $stmt = $pdo->prepare("INSERT INTO notifications (idVendeur, type, message) VALUES (0, 'Global', ?)");
    $stmt->execute([$message]);
} else {
    // Envoi Individuel : type = 'Individuel'
    $stmt = $pdo->prepare("INSERT INTO notifications (idVendeur, type, message) VALUES (?, 'Individuel', ?)");
    $stmt->execute([$idVendeur, $message]);
}

header("Location: admin_gestion_abonnes.php?success=1");
?>