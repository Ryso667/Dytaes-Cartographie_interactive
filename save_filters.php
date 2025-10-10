<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
require_once __DIR__ . '/Connect.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Méthode non autorisée');
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) throw new Exception('Payload invalide');

    $nom = trim($input['nom'] ?? '');
    $propriete = trim($input['propriete'] ?? '');
    $valeurs = $input['valeurs'] ?? [];

    if (empty($nom)) throw new Exception('Nom du filtre requis');
    if (empty($propriete)) throw new Exception('Propriété requise');
    if (!is_array($valeurs) || empty($valeurs)) throw new Exception('Valeurs requises');

    // Déterminer le type de filtre
    $type_filtre = ($propriete === 'Type de structure') ? 'structure' : 'localite';

    $pdo->beginTransaction();

    // Insérer le filtre principal
    $stmt = $pdo->prepare("INSERT INTO filtres (nom_filtre, type_filtre) VALUES (?, ?)");
    $stmt->execute([$nom, $type_filtre]);
    $id_filtre = $pdo->lastInsertId();

    // Insérer les valeurs du filtre
    $stmtV = $pdo->prepare("INSERT INTO valeurs_filtre (id_filtre, valeur) VALUES (?, ?)");
    foreach ($valeurs as $valeur) {
        $valeur = trim($valeur);
        if (!empty($valeur)) {
            $stmtV->execute([$id_filtre, $valeur]);
        }
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'id' => $id_filtre]);
} catch (Throwable $e) {
    if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>