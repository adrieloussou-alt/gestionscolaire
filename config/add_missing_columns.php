<?php
// config/add_missing_columns.php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Ajout des colonnes manquantes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
    </style>
</head>
<body>
    <h2>Ajout des colonnes manquantes</h2>";

try {
    // Connexion
    $pdo = new PDO("mysql:host=localhost;dbname=gestion_scolaire;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
    
    echo "<p class='success'>✓ Connecté à la base de données</p>";
    
    // 1. Ajouter classe_id si elle n'existe pas
    echo "<h3>1. Colonne classe_id dans la table eleves</h3>";
    
    try {
        $pdo->exec("ALTER TABLE eleves ADD COLUMN classe_id INT NULL AFTER adresse");
        echo "<p class='success'>✓ Colonne 'classe_id' ajoutée</p>";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            echo "<p class='warning'>⚠ Colonne 'classe_id' existe déjà</p>";
        } else {
            echo "<p class='error'>❌ Erreur: " . $e->getMessage() . "</p>";
        }
    }
    
    // 2. Mettre à jour les élèves existants avec classe_id basé sur classe
    echo "<h3>2. Mise à jour des données existantes</h3>";
    
    // D'abord, vérifions s'il y a des élèves avec l'ancien champ 'classe'
    $stmt = $pdo->query("SELECT id, classe FROM eleves WHERE classe IS NOT NULL AND classe_id IS NULL LIMIT 10");
    $eleves = $stmt->fetchAll();
    
    if (count($eleves) > 0) {
        echo "<p>" . count($eleves) . " élèves avec l'ancien champ 'classe' trouvés</p>";
        
        // Pour chaque classe textuelle, trouver l'ID correspondant
        $classes_map = [
            '6ème A' => 1,
            '6ème B' => 2,
            '5ème A' => 3,
            '5ème B' => 4,
            '4ème A' => 5,
            '4ème B' => 6,
            '3ème A' => 7,
            '3ème B' => 8
        ];
        
        $updated = 0;
        foreach ($eleves as $eleve) {
            if (isset($classes_map[$eleve['classe']])) {
                $stmt = $pdo->prepare("UPDATE eleves SET classe_id = ? WHERE id = ?");
                $stmt->execute([$classes_map[$eleve['classe']], $eleve['id']]);
                $updated++;
            }
        }
        
        echo "<p class='success'>✓ $updated élèves mis à jour avec classe_id</p>";
    } else {
        echo "<p>Aucun élève à mettre à jour</p>";
    }
    
    // 3. Vérifier la structure finale
    echo "<h3>3. Vérification de la structure</h3>";
    
    $stmt = $pdo->query("DESCRIBE eleves");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Colonne</th><th>Type</th><th>Null</th><th>Clé</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3 class='success'>✅ Opération terminée avec succès !</h3>";
    echo "<p><a href='../eleves.php'>Accéder à la gestion des élèves</a></p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Erreur: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>