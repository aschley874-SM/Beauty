<?php
session_start();
require_once "db.php";

// 1. Sécurité : Seul un 'Vendeur' peut effectuer des modifications.
// Si c'est un 'Admin', il n'a pas le droit de modifier, donc on le bloque ou on le redirige.
if (!isset($_SESSION['idUtilisateur']) || $_SESSION['typeCompte'] !== 'Vendeur') {
    header("Location: dashboard_vendeur.php");
    exit();
}

$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);
$idVendeur = $_SESSION['idUtilisateur'];

// 2. Traitement des actions
switch ($action) {
    case 'marquer_lu':
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE notifications SET estLu = 1 WHERE idNotif = ? AND idVendeur = ?");
            $stmt->execute([$id, $idVendeur]);
        }
        break;

    case 'supprimer_notif':
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE idNotif = ? AND idVendeur = ?");
            $stmt->execute([$id, $idVendeur]);
        }
        break;
}

// 3. Redirection intelligente
// On revient sur notifications.php. Si l'admin était là, on lui remet son paramètre admin_view.
$redirect = "notifications.php";
if (isset($_GET['admin_view'])) {
    $redirect .= "?admin_view=" . (int)$_GET['admin_view'];
}

header("Location: " . $redirect);
exit();
?>