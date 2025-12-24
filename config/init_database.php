<?php
// Fichier: config/init_database.php
// Script pour initialiser la base de données avec des données de test

require_once 'database.php';

try {
    echo "Initialisation de la base de données...<br>";
    
    // Créer la table des classes si elle n'existe pas
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS classes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(20) UNIQUE NOT NULL,
            niveau VARCHAR(10) NOT NULL,
            capacite INT DEFAULT 30,
            responsable_id INT NULL,
            annee_scolaire VARCHAR(9) DEFAULT '2024-2025',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    echo "✅ Table 'classes' créée ou vérifiée<br>";
    
    // Insérer des classes par défaut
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
    
    echo "✅ $inserted classes insérées<br>";
    
    // Mettre à jour la table eleves pour utiliser la référence à la classe
    // D'abord, ajouter une colonne classe_id si elle n'existe pas
    $pdo->exec("ALTER TABLE eleves ADD COLUMN IF NOT EXISTS classe_id INT NULL AFTER classe");
    
    // Mettre à jour les élèves existants avec les bonnes classes
    // (Ceci est une étape de migration)
    
    echo "<br>🎉 Initialisation terminée avec succès !<br>";
    echo '<a href="../index.php">Retour à l\'accueil</a>';
    
} catch (PDOException $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?>