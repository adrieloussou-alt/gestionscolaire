<?php
require_once 'includes/auth-check.php';
$pageTitle = "Gestion des Notes";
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
    <style>
        .grade-excellent { background-color: #d4edda !important; }
        .grade-good { background-color: #fff3cd !important; }
        .grade-average { background-color: #f8d7da !important; }
        .grade-poor { background-color: #f5c6cb !important; }
    </style>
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
                            <p class="text-muted mb-0">Saisie et consultation des notes des élèves</p>
                        </div>
                        <div>
                            <button class="btn btn-outline-primary me-2">
                                <i class="fas fa-print me-1"></i> Imprimer
                            </button>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGradeModal">
                                <i class="fas fa-plus me-1"></i> Ajouter une note
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filtres -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Classe</label>
                                    <select class="form-select">
                                        <option>Toutes les classes</option>
                                        <option>6ème A</option>
                                        <option>5ème B</option>
                                        <option>4ème A</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Matière</label>
                                    <select class="form-select">
                                        <option>Toutes les matières</option>
                                        <option>Mathématiques</option>
                                        <option>Français</option>
                                        <option>Histoire</option>
                                        <option>Anglais</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Trimestre</label>
                                    <select class="form-select">
                                        <option>Tous les trimestres</option>
                                        <option>Trimestre 1</option>
                                        <option>Trimestre 2</option>
                                        <option>Trimestre 3</option>
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter me-1"></i> Appliquer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tableau des notes -->
            <div class="row">
                <div class="col-12">
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Élève</th>
                                        <th>Classe</th>
                                        <th>Mathématiques</th>
                                        <th>Français</th>
                                        <th>Histoire</th>
                                        <th>Anglais</th>
                                        <th>Moyenne</th>
                                        <th>Rang</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $notes_eleves = [
                                        ['eleve' => 'Alice Durand', 'classe' => '6ème A', 'maths' => 16, 'francais' => 14, 'histoire' => 15, 'anglais' => 17],
                                        ['eleve' => 'David Lefevre', 'classe' => '5ème B', 'maths' => 12, 'francais' => 13, 'histoire' => 11, 'anglais' => 14],
                                        ['eleve' => 'Clara Martin', 'classe' => '4ème A', 'maths' => 18, 'francais' => 16, 'histoire' => 15, 'anglais' => 17],
                                        ['eleve' => 'Lucas Dubois', 'classe' => '3ème A', 'maths' => 10, 'francais' => 11, 'histoire' => 12, 'anglais' => 13],
                                        ['eleve' => 'Marie Bernard', 'classe' => '3ème B', 'maths' => 15, 'francais' => 14, 'histoire' => 16, 'anglais' => 15],
                                    ];
                                    
                                    foreach ($notes_eleves as $index => $notes):
                                        $moyenne = ($notes['maths'] + $notes['francais'] + $notes['histoire'] + $notes['anglais']) / 4;
                                        $grade_class = '';
                                        if ($moyenne >= 16) $grade_class = 'grade-excellent';
                                        elseif ($moyenne >= 14) $grade_class = 'grade-good';
                                        elseif ($moyenne >= 10) $grade_class = 'grade-average';
                                        else $grade_class = 'grade-poor';
                                    ?>
                                    <tr>
                                        <td><?php echo $notes['eleve']; ?></td>
                                        <td><span class="badge bg-primary"><?php echo $notes['classe']; ?></span></td>
                                        <td class="<?php echo $grade_class; ?>"><?php echo $notes['maths']; ?>/20</td>
                                        <td class="<?php echo $grade_class; ?>"><?php echo $notes['francais']; ?>/20</td>
                                        <td class="<?php echo $grade_class; ?>"><?php echo $notes['histoire']; ?>/20</td>
                                        <td class="<?php echo $grade_class; ?>"><?php echo $notes['anglais']; ?>/20</td>
                                        <td class="fw-bold <?php echo $grade_class; ?>"><?php echo number_format($moyenne, 1); ?>/20</td>
                                        <td><?php echo $index + 1; ?>e</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" title="Détails">
                                                <i class="fas fa-chart-line"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Statistiques des notes -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-chart-bar fa-3x"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="card-title">14.8/20</h4>
                                    <p class="card-text mb-0">Moyenne générale</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-user-graduate fa-3x"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="card-title">85%</h4>
                                    <p class="card-text mb-0">Taux de réussite</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-medal fa-3x"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="card-title">18.5/20</h4>
                                    <p class="card-text mb-0">Meilleure moyenne</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal d'ajout de note -->
    <div class="modal fade" id="addGradeModal" tabindex="-1" aria-labelledby="addGradeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addGradeModalLabel">Ajouter une note</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Élève</label>
                            <select class="form-select">
                                <option>Sélectionner un élève</option>
                                <option>Alice Durand</option>
                                <option>David Lefevre</option>
                                <option>Clara Martin</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Matière</label>
                            <select class="form-select">
                                <option>Sélectionner une matière</option>
                                <option>Mathématiques</option>
                                <option>Français</option>
                                <option>Histoire</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Note (sur 20)</label>
                            <input type="number" class="form-control" min="0" max="20" step="0.5">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Commentaire</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>