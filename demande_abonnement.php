<?php
session_start();
require_once "db.php";

// On utilise l'ID envoyé par le formulaire s'il existe, sinon la session
$idVendeur = isset($_POST['idVendeurCible']) ? (int)$_POST['idVendeurCible'] : $_SESSION['idUtilisateur'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Vérification si une demande est déjà en attente pour CE vendeur
    $verif = $pdo->prepare("SELECT idAbonnementVendeur FROM abonnement_vendeur WHERE idUtilisateur = ? AND statut = 'En_attente'");
    $verif->execute([$idVendeur]);
    
    if ($verif->fetch()) {
        $_SESSION['erreur'] = "Une demande est déjà en attente pour ce compte !";
        header("Location: dashboard_vendeur.php" . (isset($_POST['idVendeurCible']) ? "?admin_view=".$idVendeur : ""));
        exit();
    }

    // Insertion avec l'ID ciblé
    $stmt = $pdo->prepare("INSERT INTO abonnement_vendeur (idUtilisateur, dateDebut, dateFin, statut) VALUES (?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 MONTH), 'En_attente')");
    $stmt->execute([$idVendeur]);

    $_SESSION['message'] = "La demande de renouvellement a été envoyée avec succès !";
    header("Location: dashboard_vendeur.php" . (isset($_POST['idVendeurCible']) ? "?admin_view=".$idVendeur : ""));
    exit();
}
?>