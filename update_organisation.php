<?php
require_once 'Connect.php';

header('Content-Type: application/json');

try {
    // Récupérer les données JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['nom_complet'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Nom de l\'organisation manquant'
        ]);
        exit;
    }
    
    // Préparer les données
    $nom_complet = $input['nom_complet'];
    $type_structure = $input['type_structure'] ?? '';
    $departement = $input['departement'] ?? '';
    $adresse = $input['adresse'] ?? '';
    $localites_intervention = $input['localites_intervention'] ?? '';
    $longitude = $input['longitude'] ?? '';
    $latitude = $input['latitude'] ?? '';
    $contact_mail = $input['contact_mail'] ?? '';
    $site_internet = $input['site_internet'] ?? '';
    $contact_telephone = $input['contact_telephone'] ?? '';
    
    // Mettre à jour l'organisation dans la base de données
    $sql = "UPDATE organisation SET 
            type_structure = ?, 
            departement = ?, 
            adresse = ?, 
            localites_intervention = ?, 
            longitude = ?, 
            latitude = ?, 
            contact_mail = ?, 
            site_internet = ?, 
            contact_telephone = ? 
            WHERE nom_complet = ?";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        $type_structure,
        $departement,
        $adresse,
        $localites_intervention,
        $longitude,
        $latitude,
        $contact_mail,
        $site_internet,
        $contact_telephone,
        $nom_complet
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Organisation modifiée avec succès'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de la modification'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la modification : ' . $e->getMessage()
    ]);
}
?> 