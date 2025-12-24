<?php
require_once 'includes/auth-check.php';
$pageTitle = "Calendrier Scolaire";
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
    <!-- FullCalendar CSS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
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
                        <h1 class="h3 mb-0"><?php echo $pageTitle; ?></h1>
                        <button class="btn btn-primary" id="addEventBtn">
                            <i class="fas fa-plus me-1"></i> Nouvel événement
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Calendrier -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Liste des événements à venir -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Événements à venir</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Réunion parents-professeurs</h6>
                                        <small class="text-muted">15 Mars</small>
                                    </div>
                                    <p class="mb-1">Salle de réunion principale</p>
                                    <small class="text-muted">14h00 - 16h00</small>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Vacances de printemps</h6>
                                        <small class="text-muted">8 - 23 Avril</small>
                                    </div>
                                    <p class="mb-1">Période de congés</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Dates importantes</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-calendar-check text-primary me-2"></i> Conseils de classe: 10-15 Juin</li>
                                <li class="mb-2"><i class="fas fa-graduation-cap text-success me-2"></i> Cérémonie de remise des diplômes: 1er Juillet</li>
                                <li class="mb-2"><i class="fas fa-book text-warning me-2"></i> Examens finaux: 20-25 Juin</li>
                                <li class="mb-2"><i class="fas fa-sun text-info me-2"></i> Vacances d'été: 5 Juillet - 2 Septembre</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FullCalendar JS -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/fr.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'fr',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: [
                {
                    title: 'Réunion parents-professeurs',
                    start: '2024-03-15T14:00:00',
                    end: '2024-03-15T16:00:00',
                    color: '#4361ee'
                },
                {
                    title: 'Vacances de printemps',
                    start: '2024-04-08',
                    end: '2024-04-23',
                    color: '#f72585'
                },
                {
                    title: 'Examens finaux',
                    start: '2024-06-20',
                    end: '2024-06-25',
                    color: '#4cc9f0'
                }
            ]
        });
        calendar.render();
        
        // Bouton d'ajout d'événement
        document.getElementById('addEventBtn').addEventListener('click', function() {
            alert('Fonctionnalité d\'ajout d\'événement à implémenter');
        });
    });
    </script>
</body>
</html>