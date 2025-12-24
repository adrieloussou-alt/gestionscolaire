<?php
require_once 'includes/auth-check.php';
$pageTitle = "Gestion des Matières";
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
        .subject-card {
            transition: all 0.3s ease;
            border-left: 4px solid;
        }
        .subject-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .subject-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 15px;
        }
        .stats-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Inclure la sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Contenu principal -->
        <div class="main-content">
            <!-- En-tête -->
            <?php 
            ob_start();
            include 'includes/header.php';
            $header = ob_get_clean();
            echo str_replace('Tableau de bord', $pageTitle, $header);
            ?>
            
            <!-- En-tête de page -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h3 mb-0"><?php echo $pageTitle; ?></h1>
                            <p class="text-muted mb-0">Gérez les matières enseignées dans l'établissement</p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
                            <i class="fas fa-plus me-1"></i> Nouvelle matière
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Cartes des matières -->
            <div class="row">
                <?php
                // Données des matières
                $matieres = [
                    [
                        'id' => 1,
                        'nom' => 'Mathématiques',
                        'description' => 'Algèbre, géométrie, analyse',
                        'enseignant' => 'Sophie Martin',
                        'couleur' => '#667eea',
                        'icon' => 'fa-calculator',
                        'eleves' => 85,
                        'heures_semaine' => 6,
                        'classes' => ['6ème A', '5ème B', '4ème A', '3ème A', '3ème B']
                    ],
                    [
                        'id' => 2,
                        'nom' => 'Français',
                        'description' => 'Grammaire, littérature, orthographe',
                        'enseignant' => 'Pierre Dubois',
                        'couleur' => '#f093fb',
                        'icon' => 'fa-book',
                        'eleves' => 78,
                        'heures_semaine' => 5,
                        'classes' => ['6ème A', '5ème B', '4ème A', '3ème B']
                    ],
                    [
                        'id' => 3,
                        'nom' => 'Histoire-Géographie',
                        'description' => 'Histoire mondiale, géographie physique et humaine',
                        'enseignant' => 'Jean Leroy',
                        'couleur' => '#4facfe',
                        'icon' => 'fa-globe-europe',
                        'eleves' => 92,
                        'heures_semaine' => 4,
                        'classes' => ['6ème A', '4ème A', '3ème A']
                    ],
                    [
                        'id' => 4,
                        'nom' => 'Anglais',
                        'description' => 'Langue anglaise, civilisation',
                        'enseignant' => 'Marie Moreau',
                        'couleur' => '#43e97b',
                        'icon' => 'fa-language',
                        'eleves' => 88,
                        'heures_semaine' => 4,
                        'classes' => ['5ème B', '4ème A', '3ème A', '3ème B']
                    ],
                    [
                        'id' => 5,
                        'nom' => 'Sciences Physiques',
                        'description' => 'Physique, chimie',
                        'enseignant' => 'Luc Petit',
                        'couleur' => '#fa709a',
                        'icon' => 'fa-atom',
                        'eleves' => 65,
                        'heures_semaine' => 3,
                        'classes' => ['4ème A', '3ème A', '3ème B']
                    ],
                    [
                        'id' => 6,
                        'nom' => 'Éducation Physique et Sportive',
                        'description' => 'Sports collectifs et individuels',
                        'enseignant' => 'Claire Roux',
                        'couleur' => '#fee140',
                        'icon' => 'fa-running',
                        'eleves' => 102,
                        'heures_semaine' => 2,
                        'classes' => ['Toutes classes']
                    ],
                    [
                        'id' => 7,
                        'nom' => 'Sciences de la Vie et de la Terre',
                        'description' => 'Biologie, géologie, écologie',
                        'enseignant' => 'Paul Bernard',
                        'couleur' => '#a8edea',
                        'icon' => 'fa-leaf',
                        'eleves' => 70,
                        'heures_semaine' => 3,
                        'classes' => ['5ème B', '4ème A', '3ème A']
                    ],
                    [
                        'id' => 8,
                        'nom' => 'Technologie',
                        'description' => 'Informatique, robotique, conception',
                        'enseignant' => 'Thomas Robert',
                        'couleur' => '#d4a5c2',
                        'icon' => 'fa-laptop-code',
                        'eleves' => 58,
                        'heures_semaine' => 2,
                        'classes' => ['4ème A', '3ème A', '3ème B']
                    ]
                ];
                
                foreach ($matieres as $matiere):
                ?>
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <div class="card subject-card h-100" style="border-left-color: <?php echo $matiere['couleur']; ?>;">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <div class="subject-icon" style="background-color: <?php echo $matiere['couleur']; ?>;">
                                    <i class="fas <?php echo $matiere['icon']; ?>"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h5 class="card-title mb-1"><?php echo $matiere['nom']; ?></h5>
                                    <p class="card-text text-muted small mb-2"><?php echo $matiere['description']; ?></p>
                                    <div class="d-flex align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-chalkboard-teacher me-1"></i>
                                            <?php echo $matiere['enseignant']; ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach ($matiere['classes'] as $classe): ?>
                                    <span class="badge bg-light text-dark stats-badge"><?php echo $classe; ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-users me-1"></i>
                                        <?php echo $matiere['eleves']; ?> élèves
                                    </small>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo $matiere['heures_semaine']; ?>h/semaine
                                    </small>
                                </div>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary view-subject" data-id="<?php echo $matiere['id']; ?>" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning edit-subject" data-id="<?php echo $matiere['id']; ?>" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-subject" data-id="<?php echo $matiere['id']; ?>" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Statistiques des matières -->
            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="chart-container">
                        <h5 class="section-title">Répartition des heures par matière</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Matière</th>
                                        <th>Heures/semaine</th>
                                        <th>Pourcentage</th>
                                        <th>Élèves inscrits</th>
                                        <th>Enseignant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total_heures = array_sum(array_column($matieres, 'heures_semaine'));
                                    foreach ($matieres as $matiere): 
                                        $pourcentage = ($matiere['heures_semaine'] / $total_heures) * 100;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="color-indicator me-2" style="width: 12px; height: 12px; background-color: <?php echo $matiere['couleur']; ?>; border-radius: 2px;"></div>
                                                <?php echo $matiere['nom']; ?>
                                            </div>
                                        </td>
                                        <td><?php echo $matiere['heures_semaine']; ?>h</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                    <div class="progress-bar" role="progressbar" style="width: <?php echo $pourcentage; ?>%; background-color: <?php echo $matiere['couleur']; ?>;"></div>
                                                </div>
                                                <span><?php echo number_format($pourcentage, 1); ?>%</span>
                                            </div>
                                        </td>
                                        <td><?php echo $matiere['eleves']; ?></td>
                                        <td><?php echo $matiere['enseignant']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="chart-container">
                        <h5 class="section-title">Synthèse</h5>
                        <div class="mb-4">
                            <h3 class="text-primary"><?php echo count($matieres); ?></h3>
                            <p class="text-muted mb-0">Matières enseignées</p>
                        </div>
                        <div class="mb-4">
                            <h3 class="text-success"><?php echo $total_heures; ?>h</h3>
                            <p class="text-muted mb-0">Heures de cours totales/semaine</p>
                        </div>
                        <div class="mb-4">
                            <h3 class="text-info"><?php echo count(array_unique(array_merge(...array_column($matieres, 'classes')))); ?></h3>
                            <p class="text-muted mb-0">Classes différentes couvertes</p>
                        </div>
                        <div class="mb-4">
                            <h3 class="text-warning"><?php echo count(array_unique(array_column($matieres, 'enseignant'))); ?></h3>
                            <p class="text-muted mb-0">Enseignants différents</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal d'ajout de matière -->
    <div class="modal fade" id="addSubjectModal" tabindex="-1" aria-labelledby="addSubjectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addSubjectModalLabel">Ajouter une nouvelle matière</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addSubjectForm">
                        <div class="mb-3">
                            <label for="subjectName" class="form-label">Nom de la matière</label>
                            <input type="text" class="form-control" id="subjectName" required>
                        </div>
                        <div class="mb-3">
                            <label for="subjectDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="subjectDescription" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="subjectTeacher" class="form-label">Enseignant responsable</label>
                            <select class="form-select" id="subjectTeacher" required>
                                <option value="">Sélectionner un enseignant</option>
                                <option>Sophie Martin</option>
                                <option>Pierre Dubois</option>
                                <option>Jean Leroy</option>
                                <option>Marie Moreau</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="subjectHours" class="form-label">Heures par semaine</label>
                            <input type="number" class="form-control" id="subjectHours" min="1" max="20" value="3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Classes concernées</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="class6A" value="6ème A">
                                <label class="form-check-label" for="class6A">6ème A</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="class5B" value="5ème B">
                                <label class="form-check-label" for="class5B">5ème B</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="class4A" value="4ème A">
                                <label class="form-check-label" for="class4A">4ème A</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="class3A" value="3ème A">
                                <label class="form-check-label" for="class3A">3ème A</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="class3B" value="3ème B">
                                <label class="form-check-label" for="class3B">3ème B</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subjectColor" class="form-label">Couleur représentative</label>
                            <input type="color" class="form-control form-control-color" id="subjectColor" value="#667eea" title="Choisir une couleur">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" form="addSubjectForm" class="btn btn-primary">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal de visualisation de matière -->
    <div class="modal fade" id="viewSubjectModal" tabindex="-1" aria-labelledby="viewSubjectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewSubjectModalLabel">Détails de la matière</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="subjectDetailsContent">
                        <!-- Contenu chargé dynamiquement -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Scripts personnalisés -->
    <script src="assets/js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion des boutons d'action
        document.querySelectorAll('.view-subject').forEach(button => {
            button.addEventListener('click', function() {
                const subjectId = this.getAttribute('data-id');
                showSubjectDetails(subjectId);
            });
        });
        
        document.querySelectorAll('.edit-subject').forEach(button => {
            button.addEventListener('click', function() {
                const subjectId = this.getAttribute('data-id');
                editSubject(subjectId);
            });
        });
        
        document.querySelectorAll('.delete-subject').forEach(button => {
            button.addEventListener('click', function() {
                const subjectId = this.getAttribute('data-id');
                deleteSubject(subjectId);
            });
        });
        
        // Soumission du formulaire d'ajout
        const addSubjectForm = document.getElementById('addSubjectForm');
        if (addSubjectForm) {
            addSubjectForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // Simulation d'ajout
                alert('Matière ajoutée avec succès (simulation)');
                const modal = bootstrap.Modal.getInstance(document.getElementById('addSubjectModal'));
                modal.hide();
                addSubjectForm.reset();
            });
        }
        
        // Fonction pour afficher les détails d'une matière
        function showSubjectDetails(id) {
            // Simulation de données
            const subjectData = {
                1: {
                    nom: "Mathématiques",
                    description: "Algèbre, géométrie, analyse. Cette matière couvre les concepts fondamentaux des mathématiques modernes.",
                    enseignant: "Sophie Martin",
                    heures: "6h/semaine",
                    eleves: "85 élèves",
                    classes: "6ème A, 5ème B, 4ème A, 3ème A, 3ème B",
                    programme: "Nombres et calculs, géométrie, grandeurs et mesures, organisation et gestion de données",
                    couleur: "#667eea"
                }
            };
            
            const subject = subjectData[id] || {
                nom: "Matière " + id,
                description: "Description non disponible",
                enseignant: "Non assigné",
                heures: "N/A",
                eleves: "N/A",
                classes: "N/A",
                programme: "Non défini",
                couleur: "#cccccc"
            };
            
            const content = `
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="mb-3" style="color: ${subject.couleur};">${subject.nom}</h4>
                        <p>${subject.description}</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h6>Informations</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><strong>Enseignant:</strong> ${subject.enseignant}</li>
                                    <li class="mb-2"><strong>Heures/semaine:</strong> ${subject.heures}</li>
                                    <li class="mb-2"><strong>Élèves inscrits:</strong> ${subject.eleves}</li>
                                    <li class="mb-2"><strong>Classes:</strong> ${subject.classes}</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Programme</h6>
                                <p class="small">${subject.programme}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="subject-icon mx-auto" style="background-color: ${subject.couleur};">
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                                <h5 class="mt-3">Statistiques</h5>
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Taux de réussite:</span>
                                        <strong>85%</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Moyenne générale:</span>
                                        <strong>14.2/20</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Assiduité:</span>
                                        <strong>92%</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('subjectDetailsContent').innerHTML = content;
            const modal = new bootstrap.Modal(document.getElementById('viewSubjectModal'));
            modal.show();
        }
        
        // Fonction pour modifier une matière
        function editSubject(id) {
            alert(`Modifier la matière ID: ${id}\n(Fonctionnalité à implémenter)`);
        }
        
        // Fonction pour supprimer une matière
        function deleteSubject(id) {
            if (confirm(`Voulez-vous vraiment supprimer cette matière ?\nCette action affectera les horaires et les notes associées.`)) {
                alert(`Matière ID: ${id} supprimée (simulation)`);
                // Ici, vous feriez une requête AJAX pour supprimer de la base de données
            }
        }
        
        // Graphique des heures par matière
        const ctx = document.createElement('canvas');
        ctx.id = 'subjectHoursChart';
        document.querySelector('.chart-container').appendChild(ctx);
        
        const subjectHoursChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($matieres, 'nom')); ?>,
                datasets: [{
                    label: 'Heures par semaine',
                    data: <?php echo json_encode(array_column($matieres, 'heures_semaine')); ?>,
                    backgroundColor: <?php echo json_encode(array_column($matieres, 'couleur')); ?>,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Distribution des heures de cours'
                    }
                },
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