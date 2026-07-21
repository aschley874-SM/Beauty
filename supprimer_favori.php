<?php
session_start();
require_once "db.php";
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM favori WHERE idFavori = ? AND idUtilisateur = ?");
    $stmt->execute([$_GET['id'], $_SESSION['idUtilisateur']]);
}
header("Location: favoris.php");