<?php
// config/install_simple.php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Installation Simple</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .step { margin: 20px 0; padding: 10px; border-left: 4px solid #ccc; }
        .success { border-color: green; color: green; }
        .error { border-color: red; color: red; }
        pre { background: #f4f4f4; padding: 10px; }
    </style>
</head>
<body>
    <h1>Installation Simple de la Base de Données</h1>";

try {
    // 1. Connexion
    echo "<div class='step'>";
    echo "<h3>1. Connexion MySQL</h3>";
    
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Connecté</p>";
    echo "</div>";
    
    // 2. Créer ou utiliser la base
    echo "<div class='step'>";
    echo "<h3>2. Base de données</h3>";
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS gestion_scolaire 
                CHARACTER SET utf8mb4 
                COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE gestion_scolaire");
    echo "<p class='success'>✓ Base 'gestion_scolaire' prête</p>";
    echo "</div>";
    
    // 3. Créer la table classes (SEULEMENT celle-ci d'abord)
    echo "<div class='step'>";
    echo "<h3>3. Création table 'classes'</h3>";
    
    $sql_classes = "
    CREATE TABLE IF NOT EXISTS classes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(20) UNIQUE NOT NULL,
        niveau VARCHAR(10) NOT NULL,
        capacite INT DEFAULT 30,
        responsable_id INT NULL,
        annee_scolaire VARCHAR(9) DEFAULT '2024-2025',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB";
    
    $pdo->exec($sql_classes);
    echo "<p class='success'>✓ Table 'classes' créée</p>";
    echo "</div>";
    
    // 4. Insérer des classes de test
    echo "<div class='step'>";
    echo "<h3>4. Insertion classes de test</h3>";
    
    $classes = [
        ['6ème A', '6ème', 30],
        ['6ème B', '6ème', 30],
        ['5ème A', '5ème', 30],
        ['5ème B', '5ème', 30],
        ['4ème A', '4ème', 30],
        ['4ème B', '4ème', 30],
        ['3ème A', '3ème', 30],
        ['3ème B', '3ème', 30]
    ];
    
    $inserted = 0;
    foreach ($classes as $classe) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO classes (nom, niveau, capacite) VALUES (?, ?, ?)");
        if ($stmt->execute($classe)) {
            $inserted++;
        }
    }
    
    echo "<p class='success'>✓ $inserted classes insérées</p>";
    echo "<pre>";
    $result = $pdo->query("SELECT * FROM classes")->fetchAll(PDO::FETCH_ASSOC);
    print_r($result);
    echo "</pre>";
    echo "</div>";
    
    // 5. Créer la table eleves (avec FOREIGN KEY COMMENTÉE pour l'instant)
    echo "<div class='step'>";
    echo "<h3>5. Création table 'eleves'</h3>";
    
    $sql_eleves = "
    CREATE TABLE IF NOT EXISTS eleves (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code_eleve VARCHAR(20) UNIQUE NOT NULL,
        nom VARCHAR(50) NOT NULL,
        prenom VARCHAR(50) NOT NULL,
        date_naissance DATE NOT NULL,
        genre ENUM('M', 'F') NOT NULL,
        email VARCHAR(100) UNIQUE,
        telephone VARCHAR(20),
        adresse TEXT,
        classe_id INT NULL,
        date_inscription DATE NOT NULL,
        statut ENUM('actif', 'inactif', 'diplomé', 'abandon') DEFAULT 'actif',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_classe (classe_id),
        INDEX idx_statut (statut)
        -- FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE SET NULL
    ) ENGINE=InnoDB";
    
    $pdo->exec($sql_eleves);
    echo "<p class='success'>✓ Table 'eleves' créée</p>";
    echo "</div>";
    
    // 6. Insérer quelques élèves de test
    echo "<div class='step'>";
    echo "<h3>6. Insertion élèves de test</h3>";
    
    $eleves = [
        ['ELE001', 'Durand', 'Alice', '2012-05-15', 'F', 'alice@ecole.fr', '01 23 45 67 89', 'Paris', 1, '2024-09-01', 'actif'],
        ['ELE002', 'Martin', 'Paul', '2011-08-20', 'M', 'paul@ecole.fr', '01 23 45 67 90', 'Paris', 2, '2024-09-01', 'actif']
    ];
    
    $eleves_inserted = 0;
    foreach ($eleves as $eleve) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO eleves 
            (code_eleve, nom, prenom, date_naissance, genre, email, telephone, adresse, classe_id, date_inscription, statut) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute($eleve)) {
            $eleves_inserted++;
        }
    }
    
    echo "<p class='success'>✓ $eleves_inserted élèves insérés</p>";
    echo "</div>";
    
    // 7. Créer table utilisateurs
    echo "<div class='step'>";
    echo "<h3>7. Création table 'utilisateurs'</h3>";
    
    $sql_users = "
    CREATE TABLE IF NOT EXISTS utilisateurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        nom VARCHAR(50) NOT NULL,
        prenom VARCHAR(50) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        role ENUM('admin', 'enseignant', 'secretaire') DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB";
    
    $pdo->exec($sql_users);
    
    // Insérer admin par défaut
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO utilisateurs 
                (username, password, nom, prenom, email, role) 
                VALUES ('admin', '$password_hash', 'Admin', 'System', 'admin@ecole.fr', 'admin')");
    
    echo "<p class='success'>✓ Table 'utilisateurs' créée avec compte admin</p>";
    echo "<p>Username: <strong>admin</strong><br>Password: <strong>admin123</strong></p>";
    echo "</div>";
    
    // 8. Résumé final
    echo "<div class='step success'>";
    echo "<h2>🎉 Installation terminée avec succès !</h2>";
    echo "<p>Les tables suivantes ont été créées :</p>";
    
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li><strong>$table</strong></li>";
    }
    echo "</ul>";
    
    echo "<p><a href='../eleves.php' style='background: #4361ee; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>
        ➡️ Aller à la gestion des élèves
    </a></p>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='step error'>";
    echo "<h3>❌ Erreur lors de l'installation</h3>";
    echo "<p><strong>Message:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>Code:</strong> " . $e->getCode() . "</p>";
    echo "<p><strong>SQLSTATE:</strong> " . $e->errorInfo[0] . "</p>";
    echo "<p>Essayez de :</p>";
    echo "<ol>";
    echo "<li>Vérifier que WAMP est démarré (icône verte)</li>";
    echo "<li>Essayer avec le mot de passe MySQL si vous l'avez changé</li>";
    echo "<li>Changer 'localhost' par '127.0.0.1'</li>";
    echo "</ol>";
    echo "</div>";
}

echo "</body></html>";
?>