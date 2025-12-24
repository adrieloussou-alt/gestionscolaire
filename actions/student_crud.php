<?php
// actions/student_crud.php
require_once '../config/database.php';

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
            addStudent();
            break;
        case 'view':
            viewStudent();
            break;
        case 'edit_form':
            editForm();
            break;
        case 'update':
            updateStudent();
            break;
        case 'bulk_update':
            bulkUpdate();
            break;
        case 'bulk_delete':
            bulkDelete();
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}

function addStudent() {
    global $pdo;
    
    $required = ['nom', 'prenom', 'date_naissance', 'genre', 'classe', 'date_inscription'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "Le champ $field est requis"]);
            return;
        }
    }
    
    // Générer code élève
    $stmt = $pdo->query("SELECT MAX(CAST(SUBSTRING(code_eleve, 4) AS UNSIGNED)) as max_id FROM eleves");
    $result = $stmt->fetch();
    $next_id = ($result['max_id'] ?? 0) + 1;
    $code_eleve = 'ELE' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
    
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
        echo json_encode(['success' => true, 'message' => 'Élève ajouté avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'insertion']);
    }
}

function viewStudent() {
    global $pdo;
    
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM eleves WHERE id = ?");
    $stmt->execute([$id]);
    $eleve = $stmt->fetch();
    
    if (!$eleve) {
        echo json_encode(['success' => false, 'message' => 'Élève non trouvé']);
        return;
    }
    
    $age = floor((time() - strtotime($eleve['date_naissance'])) / 31556926);
    
    $html = '
    <div class="row">
        <div class="col-md-3 text-center mb-4">
            <div class="avatar-container mx-auto" style="width: 80px; height: 80px; background-color: ' . getAvatarColor($eleve['nom']) . '">
                ' . strtoupper(substr($eleve['prenom'], 0, 1) . substr($eleve['nom'], 0, 1)) . '
            </div>
            <h4 class="mt-3">' . htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']) . '</h4>
            <span class="badge bg-dark">' . $eleve['code_eleve'] . '</span>
        </div>
        <div class="col-md-9">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Date de naissance :</strong><br>
                    ' . date('d/m/Y', strtotime($eleve['date_naissance'])) . ' (' . $age . ' ans)
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Genre :</strong><br>
                    ' . ($eleve['genre'] == 'M' ? 'Masculin' : 'Féminin') . '
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Classe :</strong><br>
                    <span class="badge bg-primary">' . $eleve['classe'] . '</span>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Statut :</strong><br>
                    <span class="status-badge status-' . $eleve['statut'] . '">' . ucfirst($eleve['statut']) . '</span>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Date d\'inscription :</strong><br>
                    ' . date('d/m/Y', strtotime($eleve['date_inscription'])) . '
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Email :</strong><br>
                    ' . ($eleve['email'] ? htmlspecialchars($eleve['email']) : '<span class="text-muted">Non renseigné</span>') . '
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Téléphone :</strong><br>
                    ' . ($eleve['telephone'] ? htmlspecialchars($eleve['telephone']) : '<span class="text-muted">Non renseigné</span>') . '
                </div>
                <div class="col-12 mb-3">
                    <strong>Adresse :</strong><br>
                    ' . ($eleve['adresse'] ? nl2br(htmlspecialchars($eleve['adresse'])) : '<span class="text-muted">Non renseignée</span>') . '
                </div>
            </div>
        </div>
    </div>';
    
    echo json_encode(['success' => true, 'html' => $html]);
}

function editForm() {
    global $pdo;
    
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM eleves WHERE id = ?");
    $stmt->execute([$id]);
    $eleve = $stmt->fetch();
    
    if (!$eleve) {
        echo json_encode(['success' => false, 'message' => 'Élève non trouvé']);
        return;
    }
    
    // Récupérer les classes
    $classes_stmt = $pdo->query("SELECT DISTINCT classe FROM eleves WHERE classe IS NOT NULL ORDER BY classe");
    $classes = $classes_stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $html = '
    <input type="hidden" name="id" value="' . $eleve['id'] . '">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="nom" value="' . htmlspecialchars($eleve['nom']) . '" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Prénom <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="prenom" value="' . htmlspecialchars($eleve['prenom']) . '" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="date_naissance" value="' . $eleve['date_naissance'] . '" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Genre <span class="text-danger">*</span></label>
            <select class="form-select" name="genre" required>
                <option value="M" ' . ($eleve['genre'] == 'M' ? 'selected' : '') . '>Masculin</option>
                <option value="F" ' . ($eleve['genre'] == 'F' ? 'selected' : '') . '>Féminin</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="' . htmlspecialchars($eleve['email']) . '">
        </div>
        <div class="col-md-6">
            <label class="form-label">Téléphone</label>
            <input type="tel" class="form-control" name="telephone" value="' . htmlspecialchars($eleve['telephone']) . '">
        </div>
        <div class="col-md-6">
            <label class="form-label">Classe <span class="text-danger">*</span></label>
            <select class="form-select" name="classe" required>';
    
    foreach ($classes as $classe) {
        $html .= '<option value="' . htmlspecialchars($classe) . '" ' . ($eleve['classe'] == $classe ? 'selected' : '') . '>' . htmlspecialchars($classe) . '</option>';
    }
    
    $html .= '</select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Statut <span class="text-danger">*</span></label>
            <select class="form-select" name="statut" required>
                <option value="actif" ' . ($eleve['statut'] == 'actif' ? 'selected' : '') . '>Actif</option>
                <option value="inactif" ' . ($eleve['statut'] == 'inactif' ? 'selected' : '') . '>Inactif</option>
                <option value="diplomé" ' . ($eleve['statut'] == 'diplomé' ? 'selected' : '') . '>Diplômé</option>
                <option value="abandon" ' . ($eleve['statut'] == 'abandon' ? 'selected' : '') . '>Abandon</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Date d\'inscription <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="date_inscription" value="' . $eleve['date_inscription'] . '" required>
        </div>
        <div class="col-12">
            <label class="form-label">Adresse</label>
            <textarea class="form-control" name="adresse" rows="2">' . htmlspecialchars($eleve['adresse']) . '</textarea>
        </div>
    </div>';
    
    echo json_encode(['success' => true, 'html' => $html]);
}

function updateStudent() {
    global $pdo;
    
    $id = intval($_POST['id']);
    
    $sql = "UPDATE eleves SET 
            nom = ?, prenom = ?, date_naissance = ?, genre = ?, 
            email = ?, telephone = ?, adresse = ?, classe = ?, 
            date_inscription = ?, statut = ? 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['date_naissance'],
        $_POST['genre'],
        $_POST['email'] ?? '',
        $_POST['telephone'] ?? '',
        $_POST['adresse'] ?? '',
        $_POST['classe'],
        $_POST['date_inscription'],
        $_POST['statut'],
        $id
    ]);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Élève mis à jour avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
    }
}

function bulkUpdate() {
    global $pdo;
    
    $data = json_decode(file_get_contents('php://input'), true);
    $ids = array_map('intval', $data['ids'] ?? []);
    $statut = $data['statut'] ?? '';
    
    if (empty($ids) || empty($statut)) {
        echo json_encode(['success' => false, 'message' => 'Données manquantes']);
        return;
    }
    
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $sql = "UPDATE eleves SET statut = ? WHERE id IN ($placeholders)";
    $params = array_merge([$statut], $ids);
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute($params);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => count($ids) . ' élève(s) mis à jour']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
    }
}

function bulkDelete() {
    global $pdo;
    
    $data = json_decode(file_get_contents('php://input'), true);
    $ids = array_map('intval', $data['ids'] ?? []);
    
    if (empty($ids)) {
        echo json_encode(['success' => false, 'message' => 'Aucun élève sélectionné']);
        return;
    }
    
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $sql = "DELETE FROM eleves WHERE id IN ($placeholders)";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute($ids);
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => count($ids) . ' élève(s) supprimé(s)']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
}

function getAvatarColor($nom) {
    $colors = ['#4361ee', '#3a0ca3', '#f72585', '#4cc9f0', '#7209b7'];
    $hash = crc32($nom);
    return $colors[abs($hash) % count($colors)];
}
?>