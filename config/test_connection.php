<?php
// config/test_connection.php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Test de Connexion MySQL</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: blue; }
        pre { background: #f4f4f4; padding: 10px; border-left: 3px solid #ccc; }
    </style>
</head>
<body>
    <h2>Diagnostic de Connexion MySQL</h2>";

try {
    // Étape 1: Connexion simple à MySQL
    echo "<h3>Étape 1: Connexion au serveur MySQL</h3>";
    
    $host = 'localhost';
    $user = 'root';
    $pass = ''; // Vide pour WAMP par défaut
    
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
    
    echo "<p class='success'>✓ Connexion réussie au serveur MySQL</p>";
    
    // Étape 2: Vérifier si la base existe
    echo "<h3>Étape 2: Vérification de la base de données</h3>";
    
    $databases = $pdo->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<p>Bases de données trouvées: " . count($databases) . "</p>";
    echo "<pre>";
    print_r($databases);
    echo "</pre>";
    
    if (in_array('gestion_scolaire', $databases)) {
        echo "<p class='success'>✓ Base 'gestion_scolaire' existe</p>";
        
        // Étape 3: Vérifier les tables
        echo "<h3>Étape 3: Tables dans 'gestion_scolaire'</h3>";
        
        $pdo->exec("USE gestion_scolaire");
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($tables)) {
            echo "<p class='error'>❌ Aucune table dans la base 'gestion_scolaire'</p>";
        } else {
            echo "<p>Tables trouvées: " . count($tables) . "</p>";
            echo "<pre>";
            print_r($tables);
            echo "</pre>";
            
            // Vérifier spécifiquement la table 'classes'
            if (in_array('classes', $tables)) {
                echo "<p class='success'>✓ Table 'classes' existe</p>";
                
                // Afficher la structure
                $structure = $pdo->query("DESCRIBE classes")->fetchAll(PDO::FETCH_ASSOC);
                echo "<h4>Structure de la table 'classes':</h4>";
                echo "<table border='1' cellpadding='5'>";
                echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
                foreach ($structure as $row) {
                    echo "<tr>";
                    echo "<td>{$row['Field']}</td>";
                    echo "<td>{$row['Type']}</td>";
                    echo "<td>{$row['Null']}</td>";
                    echo "<td>{$row['Key']}</td>";
                    echo "<td>{$row['Default']}</td>";
                    echo "<td>{$row['Extra']}</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p class='error'>❌ Table 'classes' n'existe pas</p>";
            }
        }
        
    } else {
        echo "<p class='error'>❌ Base 'gestion_scolaire' n'existe pas</p>";
    }
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Erreur PDO: " . $e->getMessage() . "</p>";
    echo "<p>Code d'erreur: " . $e->getCode() . "</p>";
}

echo "</body></html>";
?>