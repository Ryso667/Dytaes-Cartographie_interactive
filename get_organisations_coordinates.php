<?php
require_once 'Connect.php';

header('Content-Type: application/json');

try {
    // S'assurer que PDO lève des exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer toutes les organisations avec coordonnées valides
    $sql = "SELECT nom_complet, type_structure, departement, adresse, localites_intervention, longitude, latitude, contact_mail, site_internet, contact_telephone 
            FROM organisation 
            WHERE longitude IS NOT NULL AND latitude IS NOT NULL 
              AND longitude != '' AND latitude != ''";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $organisations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$organisations) {
        echo json_encode([
            'success' => false,
            'message' => 'Aucune organisation avec des coordonnées trouvée dans la base de données.'
        ]);
        exit;
    }

    $coordinates = [];
    foreach ($organisations as $org) {
        $coordinates[] = [
            'latitude' => floatval($org['latitude']),
            'longitude' => floatval($org['longitude']),
            'properties' => [
                'nom_complet' => $org['nom_complet'],
                'type_structure' => $org['type_structure'] ?? '',
                'departement' => $org['departement'] ?? '',
                'localites_intervention' => $org['localites_intervention'] ?? '',
                'adresse' => $org['adresse'] ?? '',
                'site_internet' => $org['site_internet'] ?? '',
                'contact_telephone' => $org['contact_telephone'] ?? '',
                'contact_mail' => $org['contact_mail'] ?? ''
            ]
        ];
    }

    echo json_encode([
        'success' => true,
        'message' => count($coordinates) . ' organisations trouvées avec des coordonnées.',
        'coordinates' => $coordinates
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des coordonnées : ' . $e->getMessage()
    ]);
}
?>
