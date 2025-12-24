<?php
require_once 'includes/auth-check.php';
$pageTitle = "Paramètres";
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
                    <h1 class="h3 mb-0"><?php echo $pageTitle; ?></h1>
                    <p class="text-muted">Gérez les paramètres de l'application</p>
                </div>
            </div>
            
            <div class="row">
                <!-- Navigation des paramètres -->
                <div class="col-md-3">
                    <div class="list-group">
                        <a href="#profile" class="list-group-item list-group-item-action active" data-bs-toggle="tab">
                            <i class="fas fa-user me-2"></i> Profil
                        </a>
                        <a href="#security" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                            <i class="fas fa-shield-alt me-2"></i> Sécurité
                        </a>
                        <a href="#notifications" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                            <i class="fas fa-bell me-2"></i> Notifications
                        </a>
                        <a href="#school" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                            <i class="fas fa-school me-2"></i> Établissement
                        </a>
                        <a href="#system" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                            <i class="fas fa-cog me-2"></i> Système
                        </a>
                    </div>
                </div>
                
                <!-- Contenu des paramètres -->
                <div class="col-md-9">
                    <div class="tab-content">
                        <!-- Onglet Profil -->
                        <div class="tab-pane fade show active" id="profile">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Informations du profil</h5>
                                </div>
                                <div class="card-body">
                                    <form>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Nom</label>
                                                <input type="text" class="form-control" value="Admin">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Prénom</label>
                                                <input type="text" class="form-control" value="Administrateur">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" value="admin@ecole.fr">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Téléphone</label>
                                                <input type="tel" class="form-control" value="01 23 45 67 89">
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Onglet Sécurité -->
                        <div class="tab-pane fade" id="security">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Sécurité du compte</h5>
                                </div>
                                <div class="card-body">
                                    <form>
                                        <div class="mb-3">
                                            <label class="form-label">Mot de passe actuel</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Nouveau mot de passe</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Confirmer le nouveau mot de passe</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Onglet Notifications -->
                        <div class="tab-pane fade" id="notifications">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Préférences de notifications</h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="notifEmail" checked>
                                        <label class="form-check-label" for="notifEmail">Notifications par email</label>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="notifSMS">
                                        <label class="form-check-label" for="notifSMS">Notifications par SMS</label>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="notifInApp" checked>
                                        <label class="form-check-label" for="notifInApp">Notifications dans l'application</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Enregistrer les préférences</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>