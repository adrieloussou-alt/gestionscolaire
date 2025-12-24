<?php
// Fonctions utilitaires pour l'application

/**
 * Formate une date au format français
 */
function format_date_fr($date, $format = 'd/m/Y') {
    if (empty($date) || $date == '0000-00-00') {
        return '';
    }
    return date($format, strtotime($date));
}

/**
 * Calcule l'âge à partir d'une date de naissance
 */
function calculate_age($date_naissance) {
    if (empty($date_naissance)) {
        return '';
    }
    $today = new DateTime();
    $birthdate = new DateTime($date_naissance);
    $age = $today->diff($birthdate);
    return $age->y;
}

/**
 * Génère un avatar avec les initiales
 */
function generate_avatar($nom, $prenom, $size = 40) {
    $initial = strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
    $colors = ['#4361ee', '#3a0ca3', '#f72585', '#4cc9f0', '#7209b7'];
    $color = $colors[rand(0, count($colors) - 1)];
    
    return '<div class="avatar-initials" style="width: ' . $size . 'px; height: ' . $size . 'px; background-color: ' . $color . '; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: ' . ($size * 0.4) . 'px;">' . $initial . '</div>';
}

/**
 * Récupère les statistiques des élèves
 */
function get_eleves_stats($pdo) {
    $stats = [];
    
    // Total élèves
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM eleves");
    $stats['total'] = $stmt->fetch()['total'];
    
    // Par statut
    $stmt = $pdo->query("SELECT statut, COUNT(*) as count FROM eleves GROUP BY statut");
    $stats['par_statut'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Par classe
    $stmt = $pdo->query("SELECT classe, COUNT(*) as count FROM eleves GROUP BY classe ORDER BY classe");
    $stats['par_classe'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Par genre
    $stmt = $pdo->query("SELECT genre, COUNT(*) as count FROM eleves GROUP BY genre");
    $stats['par_genre'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    return $stats;
}

/**
 * Exporte les élèves en CSV
 */
function export_eleves_csv($pdo, $filters = []) {
    $where = [];
    $params = [];
    
    if (!empty($filters['classe']) && $filters['classe'] != 'all') {
        $where[] = "classe = ?";
        $params[] = $filters['classe'];
    }
    
    if (!empty($filters['statut']) && $filters['statut'] != 'all') {
        $where[] = "statut = ?";
        $params[] = $filters['statut'];
    }
    
    if (!empty($filters['search'])) {
        $where[] = "(nom LIKE ? OR prenom LIKE ? OR code_eleve LIKE ? OR email LIKE ?)";
        $search = '%' . $filters['search'] . '%';
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
    }
    
    $where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
    
    $sql = "SELECT * FROM eleves $where_clause ORDER BY nom, prenom";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $eleves = $stmt->fetchAll();
    
    // Générer le CSV
    $filename = 'eleves_export_' . date('Y-m-d_H-i-s') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    
    $output = fopen('php://output', 'w');
    
    // En-têtes
    fputcsv($output, ['ID', 'Code', 'Nom', 'Prénom', 'Date Naissance', 'Âge', 'Genre', 'Email', 'Téléphone', 'Classe', 'Statut', 'Date Inscription', 'Adresse']);
    
    // Données
    foreach ($eleves as $eleve) {
        fputcsv($output, [
            $eleve['id'],
            $eleve['code_eleve'],
            $eleve['nom'],
            $eleve['prenom'],
            format_date_fr($eleve['date_naissance']),
            calculate_age($eleve['date_naissance']),
            $eleve['genre'] == 'M' ? 'Masculin' : 'Féminin',
            $eleve['email'],
            $eleve['telephone'],
            $eleve['classe'],
            ucfirst($eleve['statut']),
            format_date_fr($eleve['date_inscription']),
            $eleve['adresse']
        ]);
    }
    
    fclose($output);
    exit;
}

/**
 * Exporte les élèves en PDF
 */
function export_eleves_pdf($pdo, $filters = []) {
    require_once('../vendor/autoload.php'); // Nécessite TCPDF ou Dompdf
    
    // Implémentation simplifiée - à compléter avec une librairie PDF
    // Pour l'instant, retourne un message d'erreur
    return "L'export PDF nécessite l'installation d'une librairie PDF (TCPDF ou Dompdf)";
}

/**
 * Vérifie si un email existe déjà
 */
function email_exists($pdo, $email, $exclude_id = null) {
    $sql = "SELECT COUNT(*) FROM eleves WHERE email = ?";
    $params = [$email];
    
    if ($exclude_id) {
        $sql .= " AND id != ?";
        $params[] = $exclude_id;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn() > 0;
}
// ... (les fonctions existantes)

/**
 * Génère une couleur d'avatar basée sur le nom
 */
function get_avatar_color($nom) {
    $colors = [
        '#4361ee', '#3a0ca3', '#f72585', '#4cc9f0', 
        '#7209b7', '#3f37c9', '#4895ef', '#560bad'
    ];
    
    $hash = crc32($nom);
    $index = abs($hash) % count($colors);
    return $colors[$index];
}

/**
 * Vérifie si une classe existe
 */
function classe_exists($pdo, $classe_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE id = ?");
    $stmt->execute([$classe_id]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Récupère le nombre d'élèves par classe
 */
function get_eleves_by_classe($pdo, $classe_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM eleves WHERE classe_id = ? AND statut = 'actif'");
    $stmt->execute([$classe_id]);
    return $stmt->fetchColumn();
}

/**
 * Vérifie si une classe a encore de la place
 */
function classe_has_capacity($pdo, $classe_id) {
    $stmt = $pdo->prepare("SELECT c.capacite, COUNT(e.id) as occupe 
                           FROM classes c 
                           LEFT JOIN eleves e ON c.id = e.classe_id AND e.statut = 'actif' 
                           WHERE c.id = ? 
                           GROUP BY c.id");
    $stmt->execute([$classe_id]);
    $result = $stmt->fetch();
    
    if (!$result) return false;
    
    return $result['occupe'] < $result['capacite'];
}
?>