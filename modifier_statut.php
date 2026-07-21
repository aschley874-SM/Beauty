<?php
session_start();
require_once "db.php";

// 1. Protection : Vérifier la connexion et le rôle
if (!isset($_SESSION['idUtilisateur']) || $_SESSION['typeCompte'] !== 'Vendeur') {
    die("Accès non autorisé.");
}

// 2. Vérification des paramètres (id de la commande et nouveau statut)
if (isset($_GET['id']) && isset($_GET['statut'])) {
    $idCommande = (int)$_GET['id'];
    $nouveauStatut = $_GET['statut'];

    try {
        // 3. Sécurité : On vérifie que la commande appartient bien à une boutique du vendeur connecté
        // On joint les tables pour remonter jusqu'à l'idUtilisateur
        $sql = "UPDATE commande c
                JOIN produit p ON c.idProduit = p.idProduit
                JOIN boutique b ON p.idBoutique = b.idBoutique
                SET c.statutCommande = ?
                WHERE c.idCommande = ? AND b.idUtilisateur = ?";
        
        $stmt = $pdo->prepare($sql);
        $resultat = $stmt->execute([$nouveauStatut, $idCommande, $_SESSION['idUtilisateur']]);

        // 4. Redirection propre après succès
        // On vérifie si une ligne a bien été modifiée
        if ($stmt->rowCount() > 0) {
            header("Location: commandes_vendeur.php?success=1");
        } else {
            // Soit l'ID est faux, soit le vendeur n'est pas le propriétaire
           header("Location: commandes_vendeur.php?error=1");
        }
        exit();

    } catch (PDOException $e) {
        die("Erreur technique : " . $e->getMessage());
    }
} else {
    header("Location: commandes_vendeur.php");
    exit();
}