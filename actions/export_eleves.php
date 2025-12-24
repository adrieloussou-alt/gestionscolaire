<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

$format = $_GET['format'] ?? 'csv';
$search = $_GET['search'] ?? '';
$classe = $_GET['classe'] ?? 'all';
$statut = $_GET['statut'] ?? 'all';
$date_inscription = $_GET['date_inscription'] ?? '';

// Construire la requête avec filtres
$where = [];
$params = [];

if (!empty($search)) {
    $where[] = "(e.nom LIKE ? OR e.prenom LIKE ? OR e.code_eleve LIKE ? OR e.email LIKE ?)";
    $search_param = '%' . $search . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if ($classe != 'all') {
    $where[] = "e.classe_id = ?";
    $params[] = $classe;
}

if ($statut != 'all') {
    $where[] = "e.statut = ?";
    $params[] = $statut;
}

if (!empty($date_inscription)) {
    $where[] = "e.date_inscription = ?";
    $params[] = $date_inscription;
}

$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Récupérer les élèves
$sql = "SELECT e.*, c.nom as classe_nom 
        FROM eleves e 
        LEFT JOIN classes c ON e.classe_id = c.id 
        $where_clause 
        ORDER BY e.nom, e.prenom";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$eleves = $stmt->fetchAll();

if ($format == 'csv') {
    // Générer le CSV
    $filename = 'eleves_export_' . date('Y-m-d_H-i-s') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    
    $output = fopen('php://output', 'w');
    
    // En-têtes
    fputcsv($output, [
        'Code', 'Nom', 'Prénom', 'Date Naissance', 'Âge', 'Genre', 
        'Email', 'Téléphone', 'Classe', 'Statut', 'Date Inscription', 'Adresse'
    ], ';');
    
    // Données
    foreach ($eleves as $eleve) {
        fputcsv($output, [
            $eleve['code_eleve'],
            $eleve['nom'],
            $eleve['prenom'],
            format_date_fr($eleve['date_naissance']),
            calculate_age($eleve['date_naissance']),
            $eleve['genre'] == 'M' ? 'Masculin' : 'Féminin',
            $eleve['email'],
            $eleve['telephone'],
            $eleve['classe_nom'] ?? $eleve['classe'],
            ucfirst($eleve['statut']),
            format_date_fr($eleve['date_inscription']),
            $eleve['adresse']
        ], ';');
    }
    
    fclose($output);
    exit;
}
?>