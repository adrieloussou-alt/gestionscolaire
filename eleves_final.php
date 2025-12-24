<?php
// eleves_final.php - Version fonctionnelle et complète
require_once 'includes/auth-check.php';
require_once 'config/database.php';

$pageTitle = "Gestion des Élèves";

// Vérifier la connexion à la base de données
try {
    // Test simple pour voir si la table eleves existe
    $test = $pdo->query("SHOW TABLES LIKE 'eleves'")->fetch();
    if (!$test) {
        die("Erreur : La table 'eleves' n'existe pas. Exécutez d'abord l'installation.");
    }
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Récupérer les paramètres
$search = $_GET['search'] ?? '';
$classe = $_GET['classe'] ?? 'all';
$statut = $_GET['statut'] ?? 'all';
$date_inscription = $_GET['date_inscription'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$action = $_GET['action'] ?? '';

// Gérer les actions simples
if ($action == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $pdo->prepare("DELETE FROM eleves WHERE id = ?")->execute([$id]);
    header("Location: eleves_final.php?success=Élève supprimé");
    exit;
}

// Nombre d'éléments par page
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Construire la requête SQL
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

// Compter le total
$count_sql = "SELECT COUNT(*) FROM eleves $where_sql";
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_eleves = $count_stmt->fetchColumn();
$total_pages = ceil($total_eleves / $per_page);

// Récupérer les élèves
$sql = "SELECT * FROM eleves $where_sql ORDER BY nom, prenom LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$eleves = $stmt->fetchAll();

// Récupérer les classes disponibles
$classes_result = $pdo->query("SELECT DISTINCT classe FROM eleves WHERE classe IS NOT NULL ORDER BY classe");
$classes_list = $classes_result->fetchAll(PDO::FETCH_COLUMN);

// Si aucune classe n'existe, utiliser des classes par défaut
if (empty($classes_list)) {
    $classes_list = ['6ème A', '6ème B', '5ème A', '5ème B', '4ème A', '4ème B', '3ème A', '3ème B'];
}

// Récupérer les statuts disponibles
$statuts_result = $pdo->query("SELECT DISTINCT statut FROM eleves");
$statuts_list = $statuts_result->fetchAll(PDO::FETCH_COLUMN);

// Fonctions utilitaires
function format_date_fr($date) {
    return date('d/m/Y', strtotime($date));
}

function calculate_age($date_naissance) {
    $birthday = new DateTime($date_naissance);
    $today = new DateTime();
    $age = $today->diff($birthday);
    return $age->y;
}

function get_avatar_color($nom) {
    $colors = ['#4361ee', '#3a0ca3', '#f72585', '#4cc9f0', '#7209b7'];
    $hash = crc32($nom);
    return $colors[abs($hash) % count($colors)];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Tableau de Bord Scolaire</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles personnalisés -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        .avatar-container {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
            margin-right: 10px;
        }
        
        .status-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-actif { background-color: #d1e7dd; color: #0f5132; }
        .status-inactif { background-color: #f8d7da; color: #842029; }
        .status-diplomé { background-color: #cff4fc; color: #055160; }
        .status-abandon { background-color: #fff3cd; color: #664d03; }
        
        .action-buttons .btn {
            padding: 3px 8px;
            margin: 0 2px;
            font-size: 0.9rem;
        }
        
        .filter-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        
        .stats-card {
            border-radius: 10px;
            padding: 15px;
            color: white;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .stats-card-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stats-card-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stats-card-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stats-card-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        
        .pagination .page-item.active .page-link {
            background-color: #4361ee;
            border-color: #4361ee;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .bulk-actions {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: none;
        }
        
        .bulk-actions.show {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Contenu principal -->
        <div class="main-content">
            <!-- Header -->
            <div class="top-bar mb-4">
                <button class="sidebar-toggle" id="sidebar-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="d-flex align-items-center">
                    <div class="input-group" style="width: 300px;">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="Rechercher...">
                    </div>
                </div>
                
                <div class="user-info">
                    <div class="user-avatar">A</div>
                    <div>
                        <div class="fw-bold">Admin</div>
                        <div class="small text-muted">Administrateur</div>
                    </div>
                </div>
            </div>
            
            <!-- Titre et boutons -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h3 mb-0"><?php echo $pageTitle; ?></h1>
                            <p class="text-muted mb-0">Gérez les élèves de l'établissement</p>
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-outline-primary me-2" onclick="exportToCSV()">
                                <i class="fas fa-file-export me-1"></i> Exporter CSV
                            </button>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                                <i class="fas fa-plus me-1"></i> Nouvel élève
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card stats-card-1">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <div>
                                <div class="stats-number"><?php echo $total_eleves; ?></div>
                                <div class="stats-label">Total Élèves</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <?php 
                    $actifs = $pdo->query("SELECT COUNT(*) FROM eleves WHERE statut = 'actif'")->fetchColumn();
                    ?>
                    <div class="stats-card stats-card-2">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-user-check fa-2x"></i>
                            </div>
                            <div>
                                <div class="stats-number"><?php echo $actifs; ?></div>
                                <div class="stats-label">Élèves Actifs</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card stats-card-3">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-chalkboard fa-2x"></i>
                            </div>
                            <div>
                                <div class="stats-number"><?php echo count($classes_list); ?></div>
                                <div class="stats-label">Classes</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <?php 
                    $nouveaux = $pdo->query("SELECT COUNT(*) FROM eleves WHERE date_inscription = CURDATE()")->fetchColumn();
                    ?>
                    <div class="stats-card stats-card-4">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-user-plus fa-2x"></i>
                            </div>
                            <div>
                                <div class="stats-number"><?php echo $nouveaux; ?></div>
                                <div class="stats-label">Nouveaux aujourd'hui</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filtres -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card filter-card">
                        <div class="card-body">
                            <form id="filterForm" method="GET" action="">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Classe</label>
                                        <select class="form-select" name="classe">
                                            <option value="all">Toutes les classes</option>
                                            <?php foreach ($classes_list as $classe_item): ?>
                                            <option value="<?php echo $classe_item; ?>" 
                                                <?php echo $classe == $classe_item ? 'selected' : ''; ?>>
                                                <?php echo $classe_item; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Statut</label>
                                        <select class="form-select" name="statut">
                                            <option value="all">Tous les statuts</option>
                                            <?php foreach ($statuts_list as $statut_item): ?>
                                            <option value="<?php echo $statut_item; ?>" 
                                                <?php echo $statut == $statut_item ? 'selected' : ''; ?>>
                                                <?php echo ucfirst($statut_item); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date d'inscription</label>
                                        <input type="date" class="form-control" name="date_inscription" 
                                               value="<?php echo $date_inscription; ?>">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <div class="d-flex gap-2 w-100">
                                            <button type="submit" class="btn btn-primary flex-grow-1">
                                                <i class="fas fa-filter me-1"></i> Filtrer
                                            </button>
                                            <a href="eleves_final.php" class="btn btn-outline-secondary">
                                                <i class="fas fa-redo"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recherche -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="liveSearch" 
                               placeholder="Rechercher un élève par nom, prénom, email..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Actions groupées -->
            <div class="bulk-actions" id="bulkActions">
                <div>
                    <span id="selectedCount">0</span> élève(s) sélectionné(s)
                </div>
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-light" onclick="sendBulkEmail()">
                        <i class="fas fa-envelope me-1"></i> Email
                    </button>
                    <button class="btn btn-sm btn-outline-light" onclick="changeBulkStatus()">
                        <i class="fas fa-edit me-1"></i> Statut
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteBulkStudents()">
                        <i class="fas fa-trash me-1"></i> Supprimer
                    </button>
                    <button class="btn btn-sm btn-outline-light" onclick="cancelSelection()">
                        Annuler
                    </button>
                </div>
            </div>
            
            <!-- Tableau des élèves -->
            <div class="row">
                <div class="col-12">
                    <div class="table-container">
                        <?php if (empty($eleves)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Aucun élève trouvé</h4>
                            <?php if ($search || $classe != 'all' || $statut != 'all'): ?>
                            <p class="text-muted mb-3">Aucun élève ne correspond à vos critères de recherche.</p>
                            <a href="eleves_final.php" class="btn btn-outline-primary">
                                Réinitialiser les filtres
                            </a>
                            <?php else: ?>
                            <p class="text-muted mb-3">Commencez par ajouter des élèves.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                                <i class="fas fa-plus me-1"></i> Ajouter le premier élève
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="studentsTable">
                                <thead>
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" class="form-check-input" id="selectAll" 
                                                   onchange="toggleSelectAll(this)">
                                        </th>
                                        <th>Code</th>
                                        <th>Nom & Prénom</th>
                                        <th>Classe</th>
                                        <th>Date Naissance</th>
                                        <th>Téléphone</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($eleves as $eleve): 
                                        $age = calculate_age($eleve['date_naissance']);
                                        $initials = strtoupper(substr($eleve['prenom'], 0, 1) . substr($eleve['nom'], 0, 1));
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input student-checkbox" 
                                                   value="<?php echo $eleve['id']; ?>"
                                                   onchange="updateBulkActions()">
                                        </td>
                                        <td>
                                            <span class="badge bg-dark"><?php echo $eleve['code_eleve']; ?></span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-container" 
                                                     style="background-color: <?php echo get_avatar_color($eleve['nom']); ?>">
                                                    <?php echo $initials; ?>
                                                </div>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']); ?></strong>
                                                    <?php if ($eleve['email']): ?>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-envelope fa-xs me-1"></i>
                                                        <?php echo htmlspecialchars($eleve['email']); ?>
                                                    </small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $eleve['classe']; ?></span>
                                        </td>
                                        <td>
                                            <?php echo format_date_fr($eleve['date_naissance']); ?>
                                            <?php if ($age): ?>
                                            <br>
                                            <small class="text-muted">(<?php echo $age; ?> ans)</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($eleve['telephone']): ?>
                                            <a href="tel:<?php echo htmlspecialchars($eleve['telephone']); ?>" 
                                               class="text-decoration-none">
                                                <i class="fas fa-phone fa-xs me-1"></i>
                                                <?php echo htmlspecialchars($eleve['telephone']); ?>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $eleve['statut']; ?>">
                                                <?php echo ucfirst($eleve['statut']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-outline-primary" 
                                                        onclick="viewStudent(<?php echo $eleve['id']; ?>)"
                                                        title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning" 
                                                        onclick="editStudent(<?php echo $eleve['id']; ?>)"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="deleteStudent(<?php echo $eleve['id']; ?>, '<?php echo htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']); ?>')"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Affichage de <?php echo ($offset + 1); ?> à 
                                <?php echo min($offset + $per_page, $total_eleves); ?> 
                                sur <?php echo $total_eleves; ?> élève(s)
                            </div>
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                        <a class="page-link" 
                                           href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&classe=<?php echo $classe; ?>&statut=<?php echo $statut; ?>&date_inscription=<?php echo $date_inscription; ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                    
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <?php if ($i == 1 || $i == $total_pages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                                <a class="page-link" 
                                                   href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&classe=<?php echo $classe; ?>&statut=<?php echo $statut; ?>&date_inscription=<?php echo $date_inscription; ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    
                                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                        <a class="page-link" 
                                           href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&classe=<?php echo $classe; ?>&statut=<?php echo $statut; ?>&date_inscription=<?php echo $date_inscription; ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal d'ajout d'élève -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStudentModalLabel">Ajouter un nouvel élève</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addStudentForm" onsubmit="return addStudent(event)">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prénom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="prenom" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="date_naissance" required 
                                       max="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Genre <span class="text-danger">*</span></label>
                                <select class="form-select" name="genre" required>
                                    <option value="">Sélectionner...</option>
                                    <option value="M">Masculin</option>
                                    <option value="F">Féminin</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" name="telephone">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Classe <span class="text-danger">*</span></label>
                                <select class="form-select" name="classe" required>
                                    <option value="">Sélectionner une classe</option>
                                    <?php foreach ($classes_list as $classe_item): ?>
                                    <option value="<?php echo $classe_item; ?>"><?php echo $classe_item; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Statut <span class="text-danger">*</span></label>
                                <select class="form-select" name="statut" required>
                                    <option value="actif">Actif</option>
                                    <option value="inactif">Inactif</option>
                                    <option value="diplomé">Diplômé</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date d'inscription <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="date_inscription" required 
                                       value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Adresse</label>
                                <textarea class="form-control" name="adresse" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <span id="submitSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modal de visualisation -->
    <div class="modal fade" id="viewStudentModal" tabindex="-1" aria-labelledby="viewStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewStudentModalLabel">Détails de l'élève</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="studentDetails">
                    <!-- Chargé dynamiquement -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal d'édition -->
    <div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editStudentModalLabel">Modifier l'élève</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editStudentForm" onsubmit="return updateStudent(event)">
                    <div class="modal-body" id="editStudentContent">
                        <!-- Chargé dynamiquement -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Variables globales
    let selectedStudents = new Set();
    
    // Recherche en temps réel
    document.getElementById('liveSearch').addEventListener('input', function() {
        clearTimeout(this.searchTimeout);
        this.searchTimeout = setTimeout(() => {
            if (this.value.length >= 2 || this.value.length === 0) {
                const url = new URL(window.location);
                if (this.value) {
                    url.searchParams.set('search', this.value);
                } else {
                    url.searchParams.delete('search');
                }
                url.searchParams.set('page', 1);
                window.location.href = url.toString();
            }
        }, 500);
    });
    
    function clearSearch() {
        document.getElementById('liveSearch').value = '';
        const url = new URL(window.location);
        url.searchParams.delete('search');
        window.location.href = url.toString();
    }
    
    // Sélection multiple
    function toggleSelectAll(checkbox) {
        const checkboxes = document.querySelectorAll('.student-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = checkbox.checked;
            if (checkbox.checked) {
                selectedStudents.add(parseInt(cb.value));
            } else {
                selectedStudents.delete(parseInt(cb.value));
            }
        });
        updateBulkActions();
    }
    
    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.student-checkbox:checked');
        selectedStudents = new Set(Array.from(checkboxes).map(cb => parseInt(cb.value)));
        
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');
        
        if (selectedStudents.size > 0) {
            selectedCount.textContent = selectedStudents.size;
            bulkActions.classList.add('show');
        } else {
            bulkActions.classList.remove('show');
        }
    }
    
    function cancelSelection() {
        document.querySelectorAll('.student-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('selectAll').checked = false;
        selectedStudents.clear();
        updateBulkActions();
    }
    
    // Actions CRUD
    function addStudent(e) {
        e.preventDefault();
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const spinner = document.getElementById('submitSpinner');
        
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
        
        const formData = new FormData(form);
        formData.append('action', 'add');
        
        fetch('actions/student_crud.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Élève ajouté avec succès');
                const modal = bootstrap.Modal.getInstance(document.getElementById('addStudentModal'));
                modal.hide();
                form.reset();
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                alert('❌ Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('❌ Une erreur est survenue');
        })
        .finally(() => {
            submitBtn.disabled = false;
            spinner.classList.add('d-none');
        });
    }
    
    function viewStudent(id) {
        fetch(`actions/student_crud.php?action=view&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('studentDetails').innerHTML = data.html;
                const modal = new bootstrap.Modal(document.getElementById('viewStudentModal'));
                modal.show();
            } else {
                alert('❌ ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('❌ Erreur de chargement');
        });
    }
    
    function editStudent(id) {
        fetch(`actions/student_crud.php?action=edit_form&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('editStudentContent').innerHTML = data.html;
                const modal = new bootstrap.Modal(document.getElementById('editStudentModal'));
                modal.show();
            } else {
                alert('❌ ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('❌ Erreur de chargement');
        });
    }
    
    function updateStudent(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        formData.append('action', 'update');
        
        fetch('actions/student_crud.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Élève mis à jour avec succès');
                const modal = bootstrap.Modal.getInstance(document.getElementById('editStudentModal'));
                modal.hide();
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                alert('❌ ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('❌ Une erreur est survenue');
        });
    }
    
    function deleteStudent(id, name) {
        if (confirm(`Voulez-vous vraiment supprimer l'élève "${name}" ?\nCette action est irréversible.`)) {
            window.location.href = `eleves_final.php?action=delete&id=${id}`;
        }
    }
    
    // Actions groupées
    function sendBulkEmail() {
        if (selectedStudents.size === 0) return;
        alert(`Envoi d'email à ${selectedStudents.size} élève(s) sélectionné(s)`);
    }
    
    function changeBulkStatus() {
        if (selectedStudents.size === 0) return;
        
        const newStatus = prompt('Nouveau statut (actif, inactif, diplomé, abandon):', 'actif');
        if (newStatus) {
            const ids = Array.from(selectedStudents);
            fetch('actions/student_crud.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'bulk_update',
                    ids: ids,
                    statut: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    window.location.reload();
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('❌ Une erreur est survenue');
            });
        }
    }
    
    function deleteBulkStudents() {
        if (selectedStudents.size === 0) return;
        
        if (confirm(`Voulez-vous vraiment supprimer ${selectedStudents.size} élève(s) ?\nCette action est irréversible.`)) {
            const ids = Array.from(selectedStudents);
            fetch('actions/student_crud.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'bulk_delete',
                    ids: ids
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    window.location.reload();
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('❌ Une erreur est survenue');
            });
        }
    }
    
    // Export CSV
    function exportToCSV() {
        const params = new URLSearchParams(window.location.search);
        window.location.href = 'actions/export_csv.php?' + params.toString();
    }
    
    // Sidebar toggle
    document.getElementById('sidebar-toggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        // Mettre à jour les checkboxes
        document.querySelectorAll('.student-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });
        
        // Tooltips
        const tooltips = document.querySelectorAll('[title]');
        tooltips.forEach(el => {
            new bootstrap.Tooltip(el);
        });
    });
    </script>
</body>
</html>