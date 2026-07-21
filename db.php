<?php
$host = 'localhost';
$dbname = 'truebeauty_market';
$username = 'root'; // Ton utilisateur par défaut
$password = 'root';     // Ton mot de passe par défaut

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>