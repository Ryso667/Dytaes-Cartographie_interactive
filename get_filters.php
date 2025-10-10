<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
require_once __DIR__ . '/Connect.php';

try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT f.id, f.nom_filtre, f.type_filtre FROM filtres f ORDER BY f.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $filtres = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $result = [];
    foreach ($filtres as $f) {
        $stmtV = $pdo->prepare("SELECT id, valeur FROM valeurs_filtre WHERE id_filtre = ? ORDER BY id ASC");
        $stmtV->execute([$f['id']]);
        $vals = $stmtV->fetchAll(PDO::FETCH_ASSOC);
        $propriete = $f['type_filtre'] === 'structure' ? 'Type de structure' : "Localités d'intervention";
        $result[] = [
            'id' => (int)$f['id'],
            'nom' => $f['nom_filtre'],
            'propriete' => $propriete,
            'type' => $f['type_filtre'],
            'valeurs' => array_map(fn($v) => $v['valeur'], $vals),
            'valeurs_items' => $vals,
        ];
    }

    echo json_encode($result, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}
?>