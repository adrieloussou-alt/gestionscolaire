<?php
require_once '../config/database.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action == 'add') {
    // Validation des données
    $required = ['nom', 'prenom', 'date_naissance', 'genre', 'classe', 'date_inscription'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "Le champ $field est requis"]);
            exit;
        }
    }
    
    try {
        // Générer un code élève
        $stmt = $pdo->query("SELECT MAX(CAST(SUBSTRING(code_eleve, 4) AS UNSIGNED)) as max_id FROM eleves");
        $result = $stmt->fetch();
        $next_id = ($result['max_id'] ?? 0) + 1;
        $code_eleve = 'ELE' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
        
        // Insérer l'élève
        $sql = "INSERT INTO eleves (code_eleve, nom, prenom, date_naissance, genre, email, telephone, adresse, classe, date_inscription, statut) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([
            $code_eleve,
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['date_naissance'],
            $_POST['genre'],
            $_POST['email'] ?? '',
            $_POST['telephone'] ?? '',
            $_POST['adresse'] ?? '',
            $_POST['classe'],
            $_POST['date_inscription'],
            $_POST['statut'] ?? 'actif'
        ]);
        
        if ($success) {
            echo json_encode([
                'success' => true,
                'message' => 'Élève ajouté avec succès',
                'redirect' => 'eleves.php'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'insertion']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
}
?>