<?php
require_once 'includes/auth-check.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = "Gestion des Classes";

// Récupérer toutes les classes avec leurs statistiques
$classes = get_classes_with_count($pdo);

// Récupérer les enseignants pour les responsables
$enseignants_stmt = $pdo->query("SELECT id, nom, prenom FROM enseignants ORDER BY nom, prenom");
$enseignants = $enseignants_stmt->fetchAll();

// Actions
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

if ($action == 'delete' && $id) {
    // Vérifier s'il y a des élèves dans la classe
    $eleves_stmt = $pdo->prepare("SELECT COUNT(*) FROM eleves WHERE classe_id = ?");
    $eleves_stmt->execute([$id]);
    $eleves_count = $eleves_stmt->fetchColumn();
    
    if ($eleves_count > 0) {
        $error = "Impossible de supprimer cette classe car elle contient $eleves_count élève(s).";
    } else {
        $delete_stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
        if ($delete_stmt->execute([$id])) {
            $success = "Classe supprimée avec succès.";
        } else {
            $error = "Erreur lors de la suppression de la classe.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Tableau de Bord Scolaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php 
            ob_start();
            include 'includes/header.php';
            $header = ob_get_clean();
            echo str_replace('Tableau de bord', $pageTitle, $header);
            ?>
            
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h3 mb-0"><?php echo $pageTitle; ?></h1>
                            <p class="text-muted mb-0">Gérez les classes de l'établissement</p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClasseModal">
                            <i class="fas fa-plus me-1"></i> Nouvelle classe
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Messages d'alerte -->
            <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ❌ <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Tableau des classes -->
            <div class="row">
                <div class="col-12">
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Niveau</th>
                                        <th>Occupation</th>
                                        <th>Capacité</th>
                                        <th>Année scolaire</th>
                                        <th>Élèves</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($classes)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-chalkboard fa-2x mb-3"></i>
                                                <p>Aucune classe créée</p>
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addClasseModal">
                                                    Créer la première classe
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($classes as $classe): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($classe['nom']); ?></strong>
                                            <?php if ($classe['responsable_id']): ?>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-chalkboard-teacher fa-xs me-1"></i>
                                                Responsable: <?php echo htmlspecialchars($classe['responsable_nom'] ?? 'Non assigné'); ?>
                                            </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($classe['niveau']); ?></span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 8px;">
                                                <?php 
                                                $pourcentage = ($classe['eleves_count'] / $classe['capacite']) * 100;
                                                $color = $pourcentage >= 90 ? 'danger' : ($pourcentage >= 75 ? 'warning' : 'success');
                                                ?>
                                                <div class="progress-bar bg-<?php echo $color; ?>" 
                                                     role="progressbar" 
                                                     style="width: <?php echo $pourcentage; ?>%">
                                                </div>
                                            </div>
                                            <small class="text-muted"><?php echo number_format($pourcentage, 1); ?>%</small>
                                        </td>
                                        <td><?php echo $classe['capacite']; ?> places</td>
                                        <td><?php echo htmlspecialchars($classe['annee_scolaire']); ?></td>
                                        <td>
                                            <a href="eleves.php?classe=<?php echo $classe['id']; ?>" 
                                               class="text-decoration-none">
                                                <i class="fas fa-users me-1"></i>
                                                <?php echo $classe['eleves_count']; ?> élève(s)
                                            </a>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="eleves.php?classe=<?php echo $classe['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary" title="Voir les élèves">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-warning edit-classe" 
                                                        data-id="<?php echo $classe['id']; ?>" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="classes.php?action=delete&id=<?php echo $classe['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   title="Supprimer"
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette classe ?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal d'ajout de classe -->
    <div class="modal fade" id="addClasseModal" tabindex="-1" aria-labelledby="addClasseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addClasseModalLabel">Ajouter une nouvelle classe</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="actions/classe_action.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label class="form-label">Nom de la classe <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nom" required 
                                   placeholder="Ex: 6ème A, 5ème B">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Niveau <span class="text-danger">*</span></label>
                            <select class="form-select" name="niveau" required>
                                <option value="">Sélectionner un niveau</option>
                                <option value="6ème">6ème</option>
                                <option value="5ème">5ème</option>
                                <option value="4ème">4ème</option>
                                <option value="3ème">3ème</option>
                                <option value="2nde">2nde</option>
                                <option value="1ère">1ère</option>
                                <option value="Terminale">Terminale</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Capacité maximale <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="capacite" required 
                                   min="10" max="40" value="30">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Année scolaire</label>
                            <input type="text" class="form-control" name="annee_scolaire" 
                                   value="2024-2025">
                        </div>
                        <?php if (!empty($enseignants)): ?>
                        <div class="mb-3">
                            <label class="form-label">Enseignant responsable</label>
                            <select class="form-select" name="responsable_id">
                                <option value="">Aucun responsable</option>
                                <?php foreach ($enseignants as $enseignant): ?>
                                <option value="<?php echo $enseignant['id']; ?>">
                                    <?php echo htmlspecialchars($enseignant['prenom'] . ' ' . $enseignant['nom']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Bouton pour ajouter le premier élève
        const addFirstStudentBtn = document.getElementById('addFirstStudentBtn');
        if (addFirstStudentBtn) {
            addFirstStudentBtn.addEventListener('click', function() {
                const modal = new bootstrap.Modal(document.getElementById('addStudentModal'));
                modal.show();
            });
        }
        
        // Exporter en CSV
        const exportCsvBtn = document.getElementById('exportCsvBtn');
        if (exportCsvBtn) {
            exportCsvBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Récupérer les paramètres actuels
                const urlParams = new URLSearchParams(window.location.search);
                const search = urlParams.get('search') || '';
                const classe = urlParams.get('classe') || 'all';
                const statut = urlParams.get('statut') || 'all';
                const date_inscription = urlParams.get('date_inscription') || '';
                
                // Rediriger vers l'export CSV
                window.location.href = `actions/export_eleves.php?format=csv&search=${encodeURIComponent(search)}&classe=${classe}&statut=${statut}&date_inscription=${encodeURIComponent(date_inscription)}`;
            });
        }
    });
    </script>
</body>
</html>