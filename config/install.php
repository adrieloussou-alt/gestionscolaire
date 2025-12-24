<?php
// Fichier: config/install.php
// Script d'installation complète de la base de données

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Installation - Gestion Scolaire</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { padding: 20px; background-color: #f5f7fb; }
        .container { max-width: 800px; }
        .step { margin-bottom: 20px; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
    </style>
</head>
<body>
    <div class='container'>
        <h1 class='mb-4'>Installation du Système de Gestion Scolaire</h1>";

try {
    // Connexion à la base de données MySQL (sans sélectionner de base)
    $host = 'localhost';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
    
    echo "<div class='step'>";
    echo "<h4>Étape 1 : Connexion au serveur MySQL</h4>";
    echo "<p class='success'>✓ Connexion réussie au serveur MySQL</p>";
    echo "</div>";
    
    // Créer la base de données si elle n'existe pas
    $pdo->exec("CREATE DATABASE IF NOT EXISTS gestion_scolaire CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE gestion_scolaire");
    
    echo "<div class='step'>";
    echo "<h4>Étape 2 : Création de la base de données</h4>";
    echo "<p class='success'>✓ Base de données 'gestion_scolaire' créée ou déjà existante</p>";
    echo "</div>";
    
    // 1. Table des utilisateurs (administrateurs)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS utilisateurs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            nom VARCHAR(50) NOT NULL,
            prenom VARCHAR(50) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            role ENUM('admin', 'enseignant', 'secretaire') DEFAULT 'admin',
            avatar VARCHAR(255) NULL,
            last_login TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");
    
    echo "<div class='step'>";
    echo "<h4>Étape 3 : Table 'utilisateurs'</h4>";
    echo "<p class='success'>✓ Table 'utilisateurs' créée</p>";
    echo "</div>";
    
    // 2. Table des classes
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS classes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(20) UNIQUE NOT NULL,
            niveau VARCHAR(10) NOT NULL,
            capacite INT DEFAULT 30,
            responsable_id INT NULL,
            annee_scolaire VARCHAR(9) DEFAULT '2024-2025',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_niveau (niveau),
            INDEX idx_responsable (responsable_id)
        ) ENGINE=InnoDB
    ");
    
    echo "<div class='step'>";
    echo "<h4>Étape 4 : Table 'classes'</h4>";
    echo "<p class='success'>✓ Table 'classes' créée</p>";
    echo "</div>";
    
    // 3. Table des élèves (MAINTENANT avec classe_id)
    $pdo->exec("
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
            classe VARCHAR(20) NULL, -- Pour compatibilité temporaire
            date_inscription DATE NOT NULL,
            statut ENUM('actif', 'inactif', 'diplomé', 'abandon') DEFAULT 'actif',
            avatar VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_classe (classe_id),
            INDEX idx_statut (statut),
            INDEX idx_nom_prenom (nom, prenom),
            FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE SET NULL
        ) ENGINE=InnoDB
    ");
    
    echo "<div class='step'>";
    echo "<h4>Étape 5 : Table 'eleves'</h4>";
    echo "<p class='success'>✓ Table 'eleves' créée</p>";
    echo "</div>";
    
    // 4. Table des parents
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS parents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            eleve_id INT NOT NULL,
            nom VARCHAR(50) NOT NULL,
            prenom VARCHAR(50) NOT NULL,
            relation ENUM('père', 'mère', 'tuteur') NOT NULL,
            email VARCHAR(100),
            telephone VARCHAR(20),
            profession VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_eleve (eleve_id),
            FOREIGN KEY (eleve_id) REFERENCES eleves(id) ON DELETE CASCADE
        ) ENGINE=InnoDB
    ");
    
    echo "<div class='step'>";
    echo "<h4>Étape 6 : Table 'parents'</h4>";
    echo "<p class='success'>✓ Table 'parents' créée</p>";
    echo "</div>";
    
    // 5. Table des enseignants
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS enseignants (
            id INT AUTO_INCREMENT PRIMARY KEY,
            matricule VARCHAR(20) UNIQUE NOT NULL,
            nom VARCHAR(50) NOT NULL,
            prenom VARCHAR(50) NOT NULL,
            date_naissance DATE,
            genre ENUM('M', 'F'),
            email VARCHAR(100) UNIQUE,
            telephone VARCHAR(20),
            specialite VARCHAR(100),
            date_embauche DATE,
            statut ENUM('actif', 'inactif', 'retraité') DEFAULT 'actif',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");
    
    echo "<div class='step'>";
    echo "<h4>Étape 7 : Table 'enseignants'</h4>";
    echo "<p class='success'>✓ Table 'enseignants' créée</p>";
    echo "</div>";
    
    // 6. Table des matières
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS matieres (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100) NOT NULL,
            code VARCHAR(20) UNIQUE,
            description TEXT,
            coefficient INT DEFAULT 1,
            couleur VARCHAR(7) DEFAULT '#4361ee',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");
    
    echo "<div class='step'>";
    echo "<h4>Étape 8 : Table 'matieres'</h4>";
    echo "<p class='success'>✓ Table 'matieres' créée</p>";
    echo "</div>";
    
    // 7. Table des notes
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS notes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            eleve_id INT NOT NULL,
            matiere_id INT NOT NULL,
            note DECIMAL(4,2) NOT NULL,
            coefficient DECIMAL(3,2) DEFAULT 1.00,
            type_note ENUM('devoir', 'examen', 'composition', 'oral') DEFAULT 'devoir',
            date_note DATE NOT NULL,
            commentaire TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_eleve (eleve_id),
            INDEX idx_matiere (matiere_id),
            FOREIGN KEY (eleve_id) REFERENCES eleves(id) ON DELETE CASCADE,
            FOREIGN KEY (matiere_id) REFERENCES matieres(id) ON DELETE CASCADE
        ) ENGINE=InnoDB
    ");
    
    echo "<div class='step'>";
    echo "<h4>Étape 9 : Table 'notes'</h4>";
    echo "<p class='success'>✓ Table 'notes' créée</p>";
    echo "</div>";
    
    // Insérer des données de test
    
    // 1. Insérer un administrateur par défaut
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO utilisateurs (username, password, nom, prenom, email, role) 
                VALUES ('admin', '$password_hash', 'Admin', 'Administrateur', 'admin@ecole.fr', 'admin')");
    
    echo "<div class='step'>";
    echo "<h4>Étape 10 : Utilisateur administrateur</h4>";
    echo "<p class='success'>✓ Compte administrateur créé</p>";
    echo "<p><strong>Identifiants :</strong><br>";
    echo "Nom d'utilisateur: <code>admin</code><br>";
    echo "Mot de passe: <code>admin123</code></p>";
    echo "</div>";
    
    // 2. Insérer des classes par défaut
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
    
    foreach ($classes as $classe) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO classes (nom, niveau, capacite) VALUES (?, ?, ?)");
        $stmt->execute($classe);
    }
    
    echo "<div class='step'>";
    echo "<h4>Étape 11 : Classes par défaut</h4>";
    echo "<p class='success'>✓ 8 classes créées (6ème à 3ème)</p>";
    echo "</div>";
    
    // 3. Insérer des élèves de test
    $eleves_test = [
        ['ELE001', 'Durand', 'Alice', '2012-05-15', 'F', 'alice.durand@ecole.fr', '01 23 45 67 89', '12 Rue de la Paix, Paris', 1, '2024-09-01', 'actif'],
        ['ELE002', 'Lefevre', 'David', '2011-08-22', 'M', 'david.lefevre@ecole.fr', '01 23 45 67 90', '25 Avenue des Champs, Paris', 2, '2024-09-01', 'actif'],
        ['ELE003', 'Martin', 'Clara', '2010-11-30', 'F', 'clara.martin@ecole.fr', '01 23 45 67 91', '8 Boulevard Haussmann, Paris', 3, '2024-09-01', 'actif'],
        ['ELE004', 'Dubois', 'Lucas', '2009-04-12', 'M', 'lucas.dubois@ecole.fr', '01 23 45 67 92', '15 Rue de Rivoli, Paris', 4, '2024-09-01', 'actif'],
        ['ELE005', 'Bernard', 'Marie', '2009-07-18', 'F', 'marie.bernard@ecole.fr', '01 23 45 67 93', '32 Rue du Faubourg, Paris', 4, '2024-09-01', 'actif'],
        ['ELE006', 'Robert', 'Tom', '2009-01-25', 'M', 'tom.robert@ecole.fr', '01 23 45 67 94', '7 Avenue de l\'Opéra, Paris', 5, '2024-09-01', 'actif'],
        ['ELE007', 'Petit', 'Emma', '2012-03-08', 'F', 'emma.petit@ecole.fr', '01 23 45 67 95', '18 Rue de la Pompe, Paris', 1, '2024-09-01', 'actif'],
        ['ELE008', 'Moreau', 'Louis', '2011-12-14', 'M', 'louis.moreau@ecole.fr', '01 23 45 67 96', '22 Rue du Cherche-Midi, Paris', 2, '2024-09-01', 'actif'],
        ['ELE009', 'Simon', 'Léa', '2010-06-19', 'F', 'lea.simon@ecole.fr', '01 23 45 67 97', '9 Rue de Passy, Paris', 3, '2024-09-01', 'inactif'],
        ['ELE010', 'Laurent', 'Paul', '2009-09-05', 'M', 'paul.laurent@ecole.fr', '01 23 45 67 98', '14 Rue de la Roquette, Paris', 4, '2024-09-01', 'diplomé']
    ];
    
    $eleves_insertes = 0;
    foreach ($eleves_test as $eleve) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO eleves (code_eleve, nom, prenom, date_naissance, genre, email, telephone, adresse, classe_id, date_inscription, statut) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute($eleve)) {
            $eleves_insertes++;
        }
    }
    
    echo "<div class='step'>";
    echo "<h4>Étape 12 : Élèves de test</h4>";
    echo "<p class='success'>✓ $eleves_insertes élèves de test créés</p>";
    echo "</div>";
    
    // 4. Insérer des parents de test
    // Récupérer les IDs des élèves
    $stmt = $pdo->query("SELECT id, nom, prenom FROM eleves LIMIT 5");
    $eleves_ids = $stmt->fetchAll();
    
    $parents_test = [];
    foreach ($eleves_ids as $eleve) {
        $parents_test[] = [$eleve['id'], 'Durand', 'Paul', 'père', 'paul.durand@gmail.com', '06 12 34 56 78', 'Ingénieur'];
        $parents_test[] = [$eleve['id'], 'Durand', 'Sophie', 'mère', 'sophie.durand@gmail.com', '06 23 45 67 89', 'Professeur'];
    }
    
    $parents_insertes = 0;
    foreach ($parents_test as $parent) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO parents (eleve_id, nom, prenom, relation, email, telephone, profession) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute($parent)) {
            $parents_insertes++;
        }
    }
    
    echo "<div class='step'>";
    echo "<h4>Étape 13 : Parents de test</h4>";
    echo "<p class='success'>✓ $parents_insertes parents de test créés</p>";
    echo "</div>";
    
    // 5. Insérer des matières par défaut
    $matieres = [
        ['Mathématiques', 'MATHS', 'Algèbre, géométrie, analyse', 4, '#667eea'],
        ['Français', 'FRAN', 'Grammaire, littérature, orthographe', 4, '#f093fb'],
        ['Histoire-Géographie', 'HIST-GEO', 'Histoire mondiale, géographie', 2, '#4facfe'],
        ['Anglais', 'ANG', 'Langue anglaise, civilisation', 2, '#43e97b'],
        ['Sciences Physiques', 'SC-PHYS', 'Physique, chimie', 3, '#fa709a'],
        ['SVT', 'SVT', 'Sciences de la Vie et de la Terre', 2, '#a8edea'],
        ['EPS', 'EPS', 'Éducation Physique et Sportive', 1, '#fee140'],
        ['Technologie', 'TECHNO', 'Informatique, robotique', 2, '#d4a5c2']
    ];
    
    $matieres_insertes = 0;
    foreach ($matieres as $matiere) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO matieres (nom, code, description, coefficient, couleur) 
                               VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute($matiere)) {
            $matieres_insertes++;
        }
    }
    
    echo "<div class='step'>";
    echo "<h4>Étape 14 : Matières par défaut</h4>";
    echo "<p class='success'>✓ $matieres_insertes matières créées</p>";
    echo "</div>";
    
    echo "<div class='step alert alert-success'>";
    echo "<h4>🎉 Installation terminée avec succès !</h4>";
    echo "<p>La base de données a été configurée avec toutes les tables nécessaires.</p>";
    echo "<div class='mt-3'>";
    echo "<a href='../index.php' class='btn btn-primary me-2'>Aller à la page de connexion</a>";
    echo "<a href='../eleves.php' class='btn btn-success'>Voir la gestion des élèves</a>";
    echo "</div>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='step alert alert-danger'>";
    echo "<h4>❌ Erreur lors de l'installation</h4>";
    echo "<p><strong>Message d'erreur :</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>Code d'erreur :</strong> " . $e->getCode() . "</p>";
    echo "<p>Vérifiez que :</p>";
    echo "<ul>";
    echo "<li>MySQL est bien démarré sur WAMP</li>";
    echo "<li>Les identifiants MySQL sont corrects</li>";
    echo "<li>Vous avez les droits de création de bases de données</li>";
    echo "</ul>";
    echo "<p>Pour WAMP, assurez-vous que le service MySQL est actif (icône verte dans la barre des tâches).</p>";
    echo "</div>";
}

echo "</div></body></html>";
?>