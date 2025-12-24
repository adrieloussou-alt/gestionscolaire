<?php
// Inclure la vérification d'authentification
require_once 'includes/auth-check.php';

// Données simulées (dans un vrai projet, viendraient de la base de données)
$total_eleves = 320;
$total_parents = 210;
$total_classes = 15;
$total_enseignants = 25;
$total_matieres = 12;

// Données des élèves
$eleves = [
    ['nom' => 'Durand', 'prenom' => 'Alice', 'parents' => 'Paul & Sophie Durand', 'classe' => '6ème A', 'date_inscription' => '12/12/2024'],
    ['nom' => 'Lefevre', 'prenom' => 'David', 'parents' => 'Marc Lefevre', 'classe' => '5ème B', 'date_inscription' => '12/12/2024'],
    ['nom' => 'Martin', 'prenom' => 'Clara', 'parents' => 'Antoine & Julie Martin', 'classe' => '4ème A', 'date_inscription' => '12/12/2024'],
    ['nom' => 'Dubois', 'prenom' => 'Lucas', 'parents' => 'Julie Dubois', 'classe' => '3ème A', 'date_inscription' => '12/12/2024'],
    ['nom' => 'Bernard', 'prenom' => 'Marie', 'parents' => 'Michel Bernard', 'classe' => '3ème B', 'date_inscription' => '12/12/2024'],
    ['nom' => 'Robert', 'prenom' => 'Tom', 'parents' => 'Céline Robert', 'classe' => '3ème A', 'date_inscription' => '12/12/2024'],
];

// Répartition par classe
$repartition_classes = [
    ['classe' => '6ème A', 'pourcentage' => 30, 'couleur' => 'primary'],
    ['classe' => '5ème B', 'pourcentage' => 20, 'couleur' => 'warning'],
    ['classe' => '4ème A', 'pourcentage' => 10, 'couleur' => 'success'],
    ['classe' => '3ème A', 'pourcentage' => 25, 'couleur' => 'danger'],
    ['classe' => 'Autres', 'pourcentage' => 15, 'couleur' => 'info'],
];

// Répartition par matière
$repartition_matieres = [
    ['matiere' => 'Mathématiques', 'pourcentage' => 25, 'couleur' => '#667eea'],
    ['matiere' => 'Français', 'pourcentage' => 20, 'couleur' => '#f093fb'],
    ['matiere' => 'Histoire', 'pourcentage' => 15, 'couleur' => '#4facfe'],
    ['matiere' => 'Anglais', 'pourcentage' => 15, 'couleur' => '#43e97b'],
    ['matiere' => 'Sport', 'pourcentage' => 10, 'couleur' => '#fa709a'],
    ['matiere' => 'Autres', 'pourcentage' => 15, 'couleur' => '#a8edea'],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Gestion Scolaire</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Styles personnalisés -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Inclure la sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Contenu principal -->
        <div class="main-content">
            <!-- Inclure l'en-tête -->
            <?php include 'includes/header.php'; ?>
            
            <!-- Cartes de statistiques -->
            <div class="row mb-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card stats-card-1">
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-number"><?php echo $total_eleves; ?></div>
                        <div class="stats-label">Total Élèves</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card stats-card-2">
                        <div class="stats-icon">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="stats-number"><?php echo $total_parents; ?></div>
                        <div class="stats-label">Total Parents</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card stats-card-3">
                        <div class="stats-icon">
                            <i class="fas fa-chalkboard"></i>
                        </div>
                        <div class="stats-number"><?php echo $total_classes; ?></div>
                        <div class="stats-label">Total Classes</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card stats-card-4">
                        <div class="stats-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stats-number"><?php echo $total_enseignants; ?></div>
                        <div class="stats-label">Total Enseignants</div>
                    </div>
                </div>
            </div>
            
            <!-- Graphiques et tableau -->
            <div class="row">
                <!-- Répartition des élèves par classe -->
                <div class="col-lg-6 mb-4">
                    <div class="chart-container">
                        <h5 class="section-title">Répartition des Élèves par Classe</h5>
                        <?php foreach ($repartition_classes as $classe): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><?php echo $classe['classe']; ?></span>
                                <span><?php echo $classe['pourcentage']; ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-<?php echo $classe['couleur']; ?>" role="progressbar" style="width: <?php echo $classe['pourcentage']; ?>%"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Répartition des matières -->
                <div class="col-lg-6 mb-4">
                    <div class="chart-container">
                        <h5 class="section-title">Répartition des Matières</h5>
                        <?php foreach ($repartition_matieres as $matiere): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><?php echo $matiere['matiere']; ?></span>
                                <span><?php echo $matiere['pourcentage']; ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: <?php echo $matiere['pourcentage']; ?>%; background-color: <?php echo $matiere['couleur']; ?>;"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Tableau des élèves -->
            <div class="row">
                <div class="col-12">
                    <div class="table-container">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="section-title mb-0">Liste des Élèves</h5>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                                <i class="fas fa-plus me-1"></i> Ajouter un élève
                            </button>
                        </div>
                        
                        <div class="mb-3">
                            <div class="input-group" style="max-width: 300px;">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="searchStudents" placeholder="Rechercher...">
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover" id="studentsTable">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prénom</th>
                                        <th>Parents</th>
                                        <th>Classe</th>
                                        <th>Date d'inscription</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($eleves as $eleve): ?>
                                    <tr>
                                        <td><?php echo $eleve['nom']; ?></td>
                                        <td><?php echo $eleve['prenom']; ?></td>
                                        <td><?php echo $eleve['parents']; ?></td>
                                        <td><span class="badge bg-primary"><?php echo $eleve['classe']; ?></span></td>
                                        <td><?php echo $eleve['date_inscription']; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary btn-action view-student" data-id="1"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-warning btn-action edit-student" data-id="1"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-outline-danger btn-action delete-student" data-id="1"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="pagination-container">
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1">Préc.</a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Suiv.</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal d'ajout d'élève (exemple) -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStudentModalLabel">Ajouter un nouvel élève</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Fonctionnalité d'ajout d'élève à implémenter.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Scripts personnalisés -->
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>