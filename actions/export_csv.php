<?php
// actions/export_csv.php
require_once '../config/database.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

// Récupérer les paramètres
$search = $_GET['search'] ?? '';
$classe = $_GET['classe'] ?? 'all';
$statut = $_GET['statut'] ?? 'all';
$date_inscription = $_GET['date_inscription'] ?? '';

// Construire la requête
$where = [];
$params = [];

if (!empty($search)) {
    $where[] = "(nom LIKE ? OR prenom LIKE ? OR code_eleve LIKE ? OR email LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if ($classe != 'all') {
    $where[] = "classe = ?";
    $params[] = $classe;
}

if ($statut != 'all') {
    $where[] = "statut = ?";
    $params[] = $statut;
}

if (!empty($date_inscription)) {
    $where[] = "date_inscription = ?";
    $params[] = $date_inscription;
}

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Récupérer les données
$sql = "SELECT * FROM eleves $where_sql ORDER BY nom, prenom";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$eleves = $stmt->fetchAll();

// Générer le CSV
$filename = 'eleves_' . date('Y-m-d_H-i-s') . '.csv';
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
    $age = floor((time() - strtotime($eleve['date_naissance'])) / 31556926);
    
    fputcsv($output, [
        $eleve['code_eleve'],
        $eleve['nom'],
        $eleve['prenom'],
        date('d/m/Y', strtotime($eleve['date_naissance'])),
        $age,
        $eleve['genre'] == 'M' ? 'Masculin' : 'Féminin',
        $eleve['email'],
        $eleve['telephone'],
        $eleve['classe'],
        ucfirst($eleve['statut']),
        
        date('d/m/Y', strtotime($eleve['date_inscription'])),
        $eleve['adresse']
    ], ';');
}

fclose($output);
exit;
?>