<?php
require_once 'Connect.php';

header('Content-Type: application/json');

try {
    // Récupérer les données JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Log pour débogage
    error_log("DELETE REQUEST - Input reçu: " . print_r($input, true));
    
    if (!$input || !isset($input['nom_complet'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Nom de l\'organisation manquant',
            'debug' => 'Input reçu: ' . json_encode($input)
        ]);
        exit;
    }
    
    $nom_complet = $input['nom_complet'];
    error_log("DELETE REQUEST - Nom complet à supprimer: " . $nom_complet);
    
    // Vérifier si l'organisation existe avant de la supprimer
    $check_sql = "SELECT COUNT(*) as count FROM organisation WHERE nom_complet = ?";
    $check_stmt = $pdo->prepare($check_sql);
    $check_stmt->execute([$nom_complet]);
    $check_result = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    error_log("DELETE REQUEST - Nombre d'organisations trouvées: " . $check_result['count']);
    
    if ($check_result['count'] == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Organisation non trouvée dans la base de données',
            'debug' => 'Recherche pour: ' . $nom_complet
        ]);
        exit;
    }
    
    // Supprimer l'organisation de la base de données
    $sql = "DELETE FROM organisation WHERE nom_complet = ?";
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([$nom_complet]);
    
    error_log("DELETE REQUEST - Résultat de la suppression: " . ($result ? 'true' : 'false'));
    error_log("DELETE REQUEST - Nombre de lignes affectées: " . $stmt->rowCount());
    
    if ($result && $stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Organisation supprimée avec succès',
            'debug' => 'Supprimée: ' . $nom_complet
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de la suppression',
            'debug' => 'Result: ' . ($result ? 'true' : 'false') . ', RowCount: ' . $stmt->rowCount()
        ]);
    }
    
} catch (Exception $e) {
    error_log("DELETE REQUEST - Exception: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la suppression : ' . $e->getMessage(),
        'debug' => 'Exception: ' . $e->getMessage()
    ]);
}
?> 