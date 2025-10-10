//Outil de test 
<?php
echo "<h1>Test des endpoints</h1>";

// Test de connexion à la base de données
echo "<h2>1. Test de connexion à la base de données</h2>";
try {
    require_once 'Connect.php';
    echo "✅ Connexion réussie à la base de données<br>";
    
    // Test de la table organisation
    $sql = "SELECT COUNT(*) as count FROM organisation";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Table organisation accessible. Nombre d'organisations : " . $result['count'] . "<br>";
    
} catch (Exception $e) {
    echo "❌ Erreur de connexion : " . $e->getMessage() . "<br>";
}

// Test de la structure de la table
echo "<h2>2. Structure de la table organisation</h2>";
try {
    $sql = "DESCRIBE organisation";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Colonne</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "❌ Erreur lors de la description de la table : " . $e->getMessage() . "<br>";
}

// Test d'une organisation existante
echo "<h2>3. Test d'une organisation existante</h2>";
try {
    $sql = "SELECT * FROM organisation LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $org = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($org) {
        echo "✅ Organisation trouvée : " . $org['nom_complet'] . "<br>";
        echo "Coordonnées : " . $org['latitude'] . ", " . $org['longitude'] . "<br>";
    } else {
        echo "⚠️ Aucune organisation trouvée dans la base<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur lors de la récupération : " . $e->getMessage() . "<br>";
}

echo "<h2>4. Test des fichiers PHP</h2>";
$files = ['delete_organisation.php', 'update_organisation.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file existe<br>";
    } else {
        echo "❌ $file n'existe pas<br>";
    }
}
?> 