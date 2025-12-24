<?php
require_once '../config/database.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$action = $_POST['action'] ?? '';

if ($action == 'add') {
    $nom = $_POST['nom'] ?? '';
    $niveau = $_POST['niveau'] ?? '';
    $capacite = $_POST['capacite'] ?? 30;
    $annee_scolaire = $_POST['annee_scolaire'] ?? '2024-2025';
    $responsable_id = $_POST['responsable_id'] ?? null;
    
    if (empty($nom) || empty($niveau)) {
        $_SESSION['error'] = "Le nom et le niveau sont requis.";
        header('Location: ../classes.php');
        exit;
    }
    
    try {
        $sql = "INSERT INTO classes (nom, niveau, capacite, annee_scolaire, responsable_id) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $niveau, $capacite, $annee_scolaire, $responsable_id]);
        
        $_SESSION['success'] = "Classe créée avec succès.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur: " . $e->getMessage();
    }
    
    header('Location: ../classes.php');
    exit;
}
?>