<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gestion_scolaire');

// Tentative de connexion
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
} catch (PDOException $e) {
    // Page d'erreur conviviale avec option d'installation
    $error_message = $e->getMessage();
    
    echo '<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Erreur de Base de Données</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background: #f8f9fa; padding-top: 50px; }
            .error-box { max-width: 800px; margin: 0 auto; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="error-box">
                <div class="alert alert-danger">
                    <h4 class="alert-heading"><i class="fas fa-database"></i> Erreur de Base de Données</h4>
                    <p><strong>Message :</strong> ' . htmlspecialchars($error_message) . '</p>
                    <hr>
                    <h5>Solutions possibles :</h5>
                    <ol>
                        <li>La base de données n\'existe pas encore</li>
                        <li>Les tables nécessaires ne sont pas créées</li>
                        <li>WAMP/MAMP n\'est pas démarré</li>
                    </ol>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-tools"></i> Outils de dépannage</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-body text-center">
                                        <h5>Installation automatique</h5>
                                        <p>Crée toutes les tables et données de test</p>
                                        <a href="config/install_simple.php" class="btn btn-primary">
                                            <i class="fas fa-magic"></i> Lancer l\'installation
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-body text-center">
                                        <h5>Diagnostic</h5>
                                        <p>Vérifie la connexion et la structure</p>
                                        <a href="config/test_connection.php" class="btn btn-info">
                                            <i class="fas fa-search"></i> Tester la connexion
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <h6>Vérifications manuelles :</h6>
                            <ul>
                                <li>WAMP doit être <span style="color: green;">●</span> VERT</li>
                                <li>phpMyAdmin doit être accessible : <a href="http://localhost/phpmyadmin" target="_blank">localhost/phpmyadmin</a></li>
                                <li>La base "gestion_scolaire" doit exister</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>';
    exit;
}

// Fonctions de base de données (avec gestion d'erreurs)
function get_all_classes($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM classes ORDER BY niveau, nom");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        // Retourner un tableau vide si la table n'existe pas
        error_log("Erreur get_all_classes: " . $e->getMessage());
        return [];
    }
}

// ... autres fonctions
?>