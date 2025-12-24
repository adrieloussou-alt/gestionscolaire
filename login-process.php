<?php
session_start();

// Simulation d'authentification (dans un vrai projet, vérifier dans la base de données)
$valid_username = 'admin';
$valid_password = 'admin123'; // En production, utiliser password_hash()

// Récupérer les données du formulaire
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Valider les identifiants
if ($username === $valid_username && $password === $valid_password) {
    // Créer la session
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'admin';
    $_SESSION['login_time'] = time();
    
    // Rediriger vers le tableau de bord
    header('Location: dashboard.php');
    exit();
} else {
    // Rediriger vers la page de connexion avec un message d'erreur
    header('Location: index.php?error=Identifiants incorrects. Veuillez réessayer.');
    exit();
}
?>