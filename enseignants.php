<?php
require_once 'includes/auth-check.php';
$pageTitle = "Gestion des Enseignants";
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
        .teacher-card {
            transition: transform 0.3s;
        }
        .teacher-card:hover {
            transform: translateY(-5px);
        }
        .subject-badge {
            font-size: 0.8rem;
            margin-right: 5px;
            margin-bottom: 5px;
        }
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
                            <p class="text-muted mb-0"><?php echo $total_enseignants ?? '25'; ?> enseignants enregistrés</p>
                        </div>
                        <button class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Ajouter un enseignant
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Cartes des enseignants -->
            <div class="row">
                <?php
                $enseignants = [
                    ['nom' => 'Martin', 'prenom' => 'Sophie', 'matiere' => 'Mathématiques', 'classes' => ['6ème A', '5ème B'], 'email' => 's.martin@ecole.fr'],
                    ['nom' => 'Dubois', 'prenom' => 'Pierre', 'matiere' => 'Français', 'classes' => ['4ème A', '3ème B'], 'email' => 'p.dubois@ecole.fr'],
                    ['nom' => 'Leroy', 'prenom' => 'Jean', 'matiere' => 'Histoire-Géographie', 'classes' => ['6ème A', '4ème A'], 'email' => 'j.leroy@ecole.fr'],
                    ['nom' => 'Moreau', 'prenom' => 'Marie', 'matiere' => 'Anglais', 'classes' => ['5ème B', '3ème A'], 'email' => 'm.moreau@ecole.fr'],
                    ['nom' => 'Petit', 'prenom' => 'Luc', 'matiere' => 'Sciences', 'classes' => ['4ème A', '3ème B'], 'email' => 'l.petit@ecole.fr'],
                    ['nom' => 'Roux', 'prenom' => 'Claire', 'matiere' => 'Sport', 'classes' => ['Toutes classes'], 'email' => 'c.roux@ecole.fr'],
                ];
                
                foreach ($enseignants as $enseignant):
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card teacher-card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-lg me-3">
                                    <div class="avatar-title bg-primary rounded-circle text-white" style="width: 60px; height: 60px; line-height: 60px; font-size: 1.5rem;">
                                        <?php echo substr($enseignant['prenom'], 0, 1) . substr($enseignant['nom'], 0, 1); ?>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="card-title mb-0"><?php echo $enseignant['prenom'] . ' ' . $enseignant['nom']; ?></h5>
                                    <p class="card-text text-muted mb-0"><?php echo $enseignant['matiere']; ?></p>
                                    <small class="text-muted"><?php echo $enseignant['email']; ?></small>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <h6 class="text-muted">Classes assignées:</h6>
                                <div>
                                    <?php foreach ($enseignant['classes'] as $classe): ?>
                                    <span class="badge bg-light text-dark subject-badge"><?php echo $classe; ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <span class="badge bg-info">10 élèves</span>
                                <span class="badge bg-success">Actif</span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="btn-group w-100">
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-envelope"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-chart-line"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Statistiques des enseignants -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="chart-container">
                        <h5 class="section-title">Répartition par matière</h5>
                        <canvas id="teacherSubjectsChart" height="200"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-container">
                        <h5 class="section-title">Heures de cours par semaine</h5>
                        <canvas id="teacherHoursChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Graphique des matières (exemple)
        const ctx1 = document.getElementById('teacherSubjectsChart').getContext('2d');
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: ['Maths', 'Français', 'Histoire', 'Anglais', 'Sciences', 'Sport', 'Autres'],
                datasets: [{
                    data: [5, 4, 3, 3, 2, 2, 6],
                    backgroundColor: [
                        '#667eea', '#f093fb', '#4facfe', '#43e97b', '#fa709a', '#fee140', '#a8edea'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Graphique des heures (exemple)
        const ctx2 = document.getElementById('teacherHoursChart').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                datasets: [{
                    label: 'Heures de cours',
                    data: [6, 8, 4, 7, 6, 2],
                    backgroundColor: '#4361ee'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Heures'
                        }
                    }
                }
            }
        });
    });
    </script>
</body>
</html>