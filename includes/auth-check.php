<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    // Rediriger vers la page de connexion
    header('Location: ../index.php?error=Veuillez vous connecter pour accéder à cette page.');
    exit();
}

// Vérifier si la session a expiré (30 minutes)
$session_timeout = 30 * 60; // 30 minutes en secondes
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $session_timeout)) {
    // Détruire la session et rediriger
    session_destroy();
    header('Location: ../index.php?error=Session expirée. Veuillez vous reconnecter.');
    exit();
}

// Mettre à jour le temps de session à chaque chargement de page
$_SESSION['login_time'] = time();
?>