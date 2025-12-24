<?php
require_once 'includes/auth-check.php';
require_once 'config/database.php';

if (empty($_GET['id'])) {
    header('Location: eleves.php');
    exit;
}

$eleve_id = (int)$_GET['id'];

// Récupérer les informations de l'élève
$stmt = $pdo->prepare("SELECT * FROM eleves WHERE id = ?");
$stmt->execute([$eleve_id]);
$eleve = $stmt->fetch();

if (!$eleve) {
    header('Location: eleves.php');
    exit;
}

// Récupérer les parents
$parents_stmt = $pdo->prepare("SELECT * FROM parents WHERE eleve_id = ?");
$parents_stmt->execute([$eleve_id]);
$parents = $parents_stmt->fetchAll();

// Récupérer les classes pour le select
$classes_stmt = $pdo->query("SELECT DISTINCT classe FROM eleves ORDER BY classe");
$classes = $classes_stmt->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = "Modifier " . $eleve['prenom'] . " " . $eleve['nom'];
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
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="eleves.php">Élèves</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Modifier <?php echo $eleve['prenom'] . ' ' . $eleve['nom']; ?></li>
                        </ol>
                    </nav>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="h3 mb-0"><?php echo $pageTitle; ?></h1>
                        <div>
                            <a href="eleves.php" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-arrow-left me-1"></i> Retour
                            </a>
                            <button type="submit" form="editStudentForm" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Enregistrer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire d'édition -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="editStudentForm" action="actions/eleve_action.php" method="POST">
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="id" value="<?php echo $eleve['id']; ?>">
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nom" value="<?php echo htmlspecialchars($eleve['nom']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Prénom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="prenom" value="<?php echo htmlspecialchars($eleve['prenom']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Date de naissance <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="date_naissance" value="<?php echo $eleve['date_naissance']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Genre <span class="text-danger">*</span></label>
                                        <select class="form-select" name="genre" required>
                                            <option value="M" <?php echo $eleve['genre'] == 'M' ? 'selected' : ''; ?>>Masculin</option>
                                            <option value="F" <?php echo $eleve['genre'] == 'F' ? 'selected' : ''; ?>>Féminin</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($eleve['email']); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Téléphone</label>
                                        <input type="tel" class="form-control" name="telephone" value="<?php echo htmlspecialchars($eleve['telephone']); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Classe <span class="text-danger">*</span></label>
                                        <select class="form-select" name="classe" required>
                                            <option value="">Sélectionner une classe</option>
                                            <?php foreach ($classes as $classe_item): ?>
                                            <option value="<?php echo htmlspecialchars($classe_item); ?>" <?php echo $eleve['classe'] == $classe_item ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($classe_item); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Statut <span class="text-danger">*</span></label>
                                        <select class="form-select" name="statut" required>
                                            <option value="actif" <?php echo $eleve['statut'] == 'actif' ? 'selected' : ''; ?>>Actif</option>
                                            <option value="inactif" <?php echo $eleve['statut'] == 'inactif' ? 'selected' : ''; ?>>Inactif</option>
                                            <option value="diplomé" <?php echo $eleve['statut'] == 'diplomé' ? 'selected' : ''; ?>>Diplômé</option>
                                            <option value="abandon" <?php echo $eleve['statut'] == 'abandon' ? 'selected' : ''; ?>>Abandon</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Date d'inscription <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="date_inscription" value="<?php echo $eleve['date_inscription']; ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Adresse</label>
                                        <textarea class="form-control" name="adresse" rows="2"><?php echo htmlspecialchars($eleve['adresse']); ?></textarea>
                                    </div>
                                </div>
                                
                                <!-- Parents -->
                                <div class="mt-4 border-top pt-3">
                                    <h5>Parents / Tuteurs</h5>
                                    <div id="parentsContainer">
                                        <?php foreach ($parents as $index => $parent): ?>
                                        <div class="parent-form border p-3 mb-3 rounded">
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">Nom</label>
                                                    <input type="text" class="form-control" name="parents[<?php echo $index; ?>][nom]" value="<?php echo htmlspecialchars($parent['nom']); ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Prénom</label>
                                                    <input type="text" class="form-control" name="parents[<?php echo $index; ?>][prenom]" value="<?php echo htmlspecialchars($parent['prenom']); ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Relation</label>
                                                    <select class="form-select" name="parents[<?php echo $index; ?>][relation]">
                                                        <option value="père" <?php echo $parent['relation'] == 'père' ? 'selected' : ''; ?>>Père</option>
                                                        <option value="mère" <?php echo $parent['relation'] == 'mère' ? 'selected' : ''; ?>>Mère</option>
                                                        <option value="tuteur" <?php echo $parent['relation'] == 'tuteur' ? 'selected' : ''; ?>>Tuteur</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="parents[<?php echo $index; ?>][email]" value="<?php echo htmlspecialchars($parent['email']); ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Téléphone</label>
                                                    <input type="tel" class="form-control" name="parents[<?php echo $index; ?>][telephone]" value="<?php echo htmlspecialchars($parent['telephone']); ?>">
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">Profession</label>
                                                    <input type="text" class="form-control" name="parents[<?php echo $index; ?>][profession]" value="<?php echo htmlspecialchars($parent['profession']); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editStudentForm');
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('actions/eleve_action.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    setTimeout(() => {
                        window.location.href = 'eleves.php';
                    }, 1000);
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('❌ Une erreur est survenue');
            });
        });
    });
    </script>
</body>
</html>