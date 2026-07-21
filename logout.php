<?php
// 1. Démarrer la session pour pouvoir y accéder
session_start();

// 2. Vider toutes les variables de session
$_SESSION = array();

// 3. Si tu utilises des cookies de session, on les supprime
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Détruire la session
session_destroy();

// 5. Rediriger l'utilisateur vers la page de connexion
header("Location: connexion.php");
exit();
?>