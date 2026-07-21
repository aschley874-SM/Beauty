<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

if (!isset($_SESSION['idUtilisateur']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: support.php");
    exit();
}

try {
    $idExpediteur = $_SESSION['idUtilisateur'];
    
    // 1. Trouver automatiquement un Administrateur existant
    // Cela évite l'erreur de contrainte étrangère si l'ID 1 n'existe pas
    $stmtAdmin = $pdo->query("SELECT idUtilisateur FROM utilisateur WHERE typeCompte = 'Admin' LIMIT 1");
    $admin = $stmtAdmin->fetch();
    
    if (!$admin) {
        die("Erreur : Aucun administrateur trouvé dans la base de données.");
    }
    $idDestinataire = $admin['idUtilisateur'];

    // 2. Sécurisation des données
    $typeMessage = $_POST['typeMessage'] ?? 'Classique';
    $contenu = htmlspecialchars($_POST['contenu'] ?? '');
    $idCommande = ($typeMessage === 'Commande' && !empty($_POST['idCommande'])) ? (int)$_POST['idCommande'] : null;

    // 3. Gestion de l'upload
    $cheminPreuve = null;
    if ($typeMessage === 'Commande' && isset($_FILES['preuve']) && $_FILES['preuve']['error'] === 0) {
        $dossier = 'preuves/'; 
        if (!is_dir($dossier)) mkdir($dossier, 0777, true);
        
        $nomFichier = uniqid() . '_' . basename($_FILES['preuve']['name']);
        $cheminPreuve = $dossier . $nomFichier;
        move_uploaded_file($_FILES['preuve']['tmp_name'], $cheminPreuve);
    }

    // 4. Insertion
    $stmt = $pdo->prepare("INSERT INTO message (idExpediteur, idDestinataire, idCommande, typeMessage, contenu, preuve) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$idExpediteur, $idDestinataire, $idCommande, $typeMessage, $contenu, $cheminPreuve]);

    $_SESSION['message_envoye'] = "Votre message a été envoyé avec succès !";
    header("Location: support.php");
    exit();

} catch (PDOException $e) {
    die("Erreur Base de données : " . $e->getMessage());
}