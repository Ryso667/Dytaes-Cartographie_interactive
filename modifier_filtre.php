<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
require_once __DIR__ . '/Connect.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Méthode non autorisée');
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) throw new Exception('Payload invalide');

    $id = (int)($input['id'] ?? 0);
    $nom = trim($input['nom'] ?? '');
    $propriete = trim($input['propriete'] ?? '');
    $valeurs = $input['valeurs'] ?? [];

    if ($id <= 0) throw new Exception('ID invalide');
    if (empty($nom)) throw new Exception('Nom du filtre requis');
    if (empty($propriete)) throw new Exception('Propriété requise');
    if (!is_array($valeurs) || empty($valeurs)) throw new Exception('Valeurs requises');

    // Déterminer le type de filtre
    $type_filtre = ($propriete === 'Type de structure') ? 'structure' : 'localite';

    $pdo->beginTransaction();

    // Mettre à jour le filtre principal
    $stmt = $pdo->prepare("UPDATE filtres SET nom_filtre = ?, type_filtre = ? WHERE id = ?");
    $stmt->execute([$nom, $type_filtre, $id]);

    // Supprimer les anciennes valeurs
    $pdo->prepare("DELETE FROM valeurs_filtre WHERE id_filtre = ?")->execute([$id]);

    // Insérer les nouvelles valeurs
    $stmtV = $pdo->prepare("INSERT INTO valeurs_filtre (id_filtre, valeur) VALUES (?, ?)");
    foreach ($valeurs as $valeur) {
        $valeur = trim($valeur);
        if (!empty($valeur)) {
            $stmtV->execute([$id, $valeur]);
        }
    }

    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Throwable $e) {
    if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>