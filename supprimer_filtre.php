<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
require_once __DIR__ . '/Connect.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception('Méthode non autorisée');
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) throw new Exception('Payload invalide');

    $id = (int)($input['id'] ?? 0);
    if ($id <= 0) throw new Exception('ID invalide');

    $pdo->beginTransaction();
    $pdo->prepare("DELETE FROM valeurs_filtre WHERE id_filtre = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM filtres WHERE id = ? LIMIT 1")->execute([$id]);
    $pdo->commit();

    echo json_encode(['success' => true]);
} catch (Throwable $e) {
    if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}



