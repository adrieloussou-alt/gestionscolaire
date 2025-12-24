<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'add':
            addEleve($pdo);
            break;
            
        case 'edit':
            editEleve($pdo);
            break;
            
        case 'delete':
            deleteEleve($pdo);
            break;
            
        case 'view':
            getEleveDetails($pdo);
            break;
            
        case 'bulk_delete':
            bulkDeleteEleves($pdo);
            break;
            
        case 'bulk_update_status':
            bulkUpdateStatus($pdo);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}

function addEleve($pdo) {
    // Validation des données
    $required = ['nom', 'prenom', 'date_naissance', 'genre', 'classe', 'date_inscription'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "Le champ $field est requis"]);
            return;
        }
    }
    
    // Vérifier l'email unique
    if (!empty($_POST['email']) && email_exists($pdo, $_POST['email'])) {
        echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé']);
        return;
    }
    
    // Générer le code élève
    $code_eleve = generate_eleve_code($pdo);
    
    // Commencer la transaction
    $pdo->beginTransaction();
    
    try {
        // Insérer l'élève
        $sql = "INSERT INTO eleves (code_eleve, nom, prenom, date_naissance, genre, email, telephone, adresse, classe, date_inscription, statut) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $code_eleve,
            secure_data($_POST['nom']),
            secure_data($_POST['prenom']),
            $_POST['date_naissance'],
            $_POST['genre'],
            secure_data($_POST['email']),
            secure_data($_POST['telephone']),
            secure_data($_POST['adresse']),
            $_POST['classe'],
            $_POST['date_inscription'],
            $_POST['statut'] ?? 'actif'
        ]);
        
        $eleve_id = $pdo->lastInsertId();
        
        // Insérer les parents
        if (!empty($_POST['parents']) && is_array($_POST['parents'])) {
            $parent_sql = "INSERT INTO parents (eleve_id, nom, prenom, relation, email, telephone, profession) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
            $parent_stmt = $pdo->prepare($parent_sql);
            
            foreach ($_POST['parents'] as $parent) {
                if (!empty($parent['nom']) && !empty($parent['prenom']) && !empty($parent['relation'])) {
                    $parent_stmt->execute([
                        $eleve_id,
                        secure_data($parent['nom']),
                        secure_data($parent['prenom']),
                        $parent['relation'],
                        secure_data($parent['email'] ?? ''),
                        secure_data($parent['telephone'] ?? ''),
                        secure_data($parent['profession'] ?? '')
                    ]);
                }
            }
        }
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Élève ajouté avec succès',
            'eleve_id' => $eleve_id,
            'code_eleve' => $code_eleve
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function editEleve($pdo) {
    if (empty($_POST['id'])) {
        echo json_encode(['success' => false, 'message' => 'ID élève manquant']);
        return;
    }
    
    $eleve_id = (int)$_POST['id'];
    
    // Vérifier l'email unique (exclure l'élève courant)
    if (!empty($_POST['email']) && email_exists($pdo, $_POST['email'], $eleve_id)) {
        echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé par un autre élève']);
        return;
    }
    
    // Mettre à jour l'élève
    $sql = "UPDATE eleves SET 
            nom = ?, prenom = ?, date_naissance = ?, genre = ?, 
            email = ?, telephone = ?, adresse = ?, classe = ?, 
            date_inscription = ?, statut = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        secure_data($_POST['nom']),
        secure_data($_POST['prenom']),
        $_POST['date_naissance'],
        $_POST['genre'],
        secure_data($_POST['email']),
        secure_data($_POST['telephone']),
        secure_data($_POST['adresse']),
        $_POST['classe'],
        $_POST['date_inscription'],
        $_POST['statut'],
        $eleve_id
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Élève mis à jour avec succès'
    ]);
}

function deleteEleve($pdo) {
    if (empty($_POST['id'])) {
        echo json_encode(['success' => false, 'message' => 'ID élève manquant']);
        return;
    }
    
    $eleve_id = (int)$_POST['id'];
    
    // Vérifier si l'élève existe
    $stmt = $pdo->prepare("SELECT code_eleve FROM eleves WHERE id = ?");
    $stmt->execute([$eleve_id]);
    
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Élève non trouvé']);
        return;
    }
    
    // Supprimer l'élève (les parents seront supprimés automatiquement grâce à CASCADE)
    $stmt = $pdo->prepare("DELETE FROM eleves WHERE id = ?");
    $stmt->execute([$eleve_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Élève supprimé avec succès'
    ]);
}

function getEleveDetails($pdo) {
    if (empty($_GET['id'])) {
        echo json_encode(['success' => false, 'message' => 'ID élève manquant']);
        return;
    }
    
    $eleve_id = (int)$_GET['id'];
    
    // Récupérer les informations de l'élève
    $sql = "SELECT e.*, 
            GROUP_CONCAT(CONCAT(p.prenom, ' ', p.nom, ' (', p.relation, ') - ', p.telephone) SEPARATOR '\\n') as parents_details
            FROM eleves e 
            LEFT JOIN parents p ON e.id = p.eleve_id 
            WHERE e.id = ? 
            GROUP BY e.id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$eleve_id]);
    $eleve = $stmt->fetch();
    
    if (!$eleve) {
        echo json_encode(['success' => false, 'message' => 'Élève non trouvé']);
        return;
    }
    
    // Formater les données pour l'affichage
    $eleve['date_naissance_formatted'] = format_date_fr($eleve['date_naissance']);
    $eleve['date_inscription_formatted'] = format_date_fr($eleve['date_inscription']);
    $eleve['age'] = calculate_age($eleve['date_naissance']);
    $eleve['genre_text'] = $eleve['genre'] == 'M' ? 'Masculin' : 'Féminin';
    $eleve['statut_text'] = ucfirst($eleve['statut']);
    
    echo json_encode([
        'success' => true,
        'eleve' => $eleve
    ]);
}

function bulkDeleteEleves($pdo) {
    if (empty($_POST['ids']) || !is_array($_POST['ids'])) {
        echo json_encode(['success' => false, 'message' => 'Aucun élève sélectionné']);
        return;
    }
    
    $ids = array_map('intval', $_POST['ids']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    
    // Supprimer les élèves
    $sql = "DELETE FROM eleves WHERE id IN ($placeholders)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids);
    
    echo json_encode([
        'success' => true,
        'message' => count($ids) . ' élève(s) supprimé(s) avec succès'
    ]);
}

function bulkUpdateStatus($pdo) {
    if (empty($_POST['ids']) || !is_array($_POST['ids']) || empty($_POST['statut'])) {
        echo json_encode(['success' => false, 'message' => 'Données manquantes']);
        return;
    }
    
    $ids = array_map('intval', $_POST['ids']);
    $statut = $_POST['statut'];
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    
    // Mettre à jour le statut
    $sql = "UPDATE eleves SET statut = ?, updated_at = CURRENT_TIMESTAMP WHERE id IN ($placeholders)";
    $params = array_merge([$statut], $ids);
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    echo json_encode([
        'success' => true,
        'message' => 'Statut de ' . count($ids) . ' élève(s) mis à jour'
    ]);
}
?>