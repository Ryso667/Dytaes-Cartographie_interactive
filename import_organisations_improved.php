<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
error_reporting(E_ALL);
ob_start();

require_once 'vendor/autoload.php';
require_once 'Connect.php'; // doit définir $pdo (instance PDO)

use PhpOffice\PhpSpreadsheet\IOFactory;

try {
    // Vérifier upload
    if (!isset($_FILES['excel-file']) || $_FILES['excel-file']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Aucun fichier Excel valide n\'a été uploadé.');
    }

    $fileTmpPath = $_FILES['excel-file']['tmp_name'];
    $fileExtension = strtolower(pathinfo($_FILES['excel-file']['name'], PATHINFO_EXTENSION));

    if (!in_array($fileExtension, ['xlsx', 'xls'])) {
        throw new Exception('Format non supporté. Utilisez .xlsx ou .xls');
    }

    // Charger Excel
    $spreadsheet = IOFactory::load($fileTmpPath);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();

    if (count($rows) < 2) {
        throw new Exception("Le fichier doit contenir au moins une ligne d'en-tête et une ligne de données.");
    }

    // Headers
    $headers = array_map('strtolower', array_map('trim', $rows[0]));

    // Mapping
    $columnMapping = [
        'nom_complet' => ['nom complet', 'nom', 'organisation'],
        'type_structure' => ['type', 'type_structure'],
        'departement' => [ 'département', 'Département'],
        'adresse' => ['adresse', 'Adresse'],
        'localites_intervention' => ['Localités_intervention ', 'zones intervention'],
        'longitude' => ['longitude', 'lon'],
        'latitude' => ['latitude', 'lat'],
        'contact_mail' => ['email', 'mail'],
        'site_internet' => ['site', 'site web', 'url'],
        'contact_telephone' => ['téléphone', 'tel', 'phone']
    ];

    $columnIndices = [];
    foreach ($columnMapping as $dbField => $possibleNames) {
        foreach ($possibleNames as $name) {
            $index = array_search(strtolower($name), $headers);
            if ($index !== false) {
                $columnIndices[$dbField] = $index;
                break;
            }
        }
    }

    if (!isset($columnIndices['nom_complet'])) {
        throw new Exception("Impossible de trouver la colonne 'Nom complet'. Colonnes détectées : " . implode(', ', $headers));
    }

    // Préparer insertion
    $sql = "INSERT INTO organisation (nom_complet, type_structure, departement, adresse, localites_intervention, longitude, latitude, contact_mail, site_internet, contact_telephone) 
            VALUES (:nom_complet, :type_structure, :departement, :adresse, :localites_intervention, :longitude, :latitude, :contact_mail, :site_internet, :contact_telephone)
            ON DUPLICATE KEY UPDATE 
                type_structure = VALUES(type_structure),
                departement = VALUES(departement),
                adresse = VALUES(adresse),
                localites_intervention = VALUES(localites_intervention),
                longitude = VALUES(longitude),
                latitude = VALUES(latitude),
                contact_mail = VALUES(contact_mail),
                site_internet = VALUES(site_internet),
                contact_telephone = VALUES(contact_telephone)";
    $stmt = $pdo->prepare($sql);

    // Statistiques
    $inserted = 0;
    $insertedNames = [];
    $updated = 0;
    $warnings = [];
    $errors = [];

    // Parcourir lignes
    for ($i = 1; $i < count($rows); $i++) {
        $row = $rows[$i];
        if (empty(array_filter($row))) continue; // ignorer ligne vide

        $data = [
            'nom_complet' => cleanValue($row[$columnIndices['nom_complet']] ?? ''),
            'type_structure' => cleanValue($row[$columnIndices['type_structure']] ?? ''),
            'departement' => cleanValue($row[$columnIndices['departement']] ?? ''),
            'adresse' => cleanValue($row[$columnIndices['adresse']] ?? ''),
            'localites_intervention' => cleanValue($row[$columnIndices['localites_intervention']] ?? ''),
            'longitude' => cleanCoordinate($row[$columnIndices['longitude']] ?? null),
            'latitude' => cleanCoordinate($row[$columnIndices['latitude']] ?? null),
            'contact_mail' => cleanEmail($row[$columnIndices['contact_mail']] ?? null, $i, $warnings),
            'site_internet' => cleanValue($row[$columnIndices['site_internet']] ?? ''),
            'contact_telephone' => cleanValue($row[$columnIndices['contact_telephone']] ?? '')
        ];

        if (empty($data['nom_complet'])) {
            $warnings[] = "Ligne " . ($i + 1) . " ignorée (nom complet vide)";
            continue;
        }

        try {
            $stmt->execute($data);
            $affected = $stmt->rowCount();

            if ($affected === 1) {
                $inserted++;
                if (!empty($data['nom_complet'])) {
                    $insertedNames[] = $data['nom_complet'];
                }
            }
            elseif ($affected === 2) $updated++;
            // si 0, c’est que la ligne existe déjà identique → rien fait
        } catch (Exception $e) {
            $errors[] = "Erreur ligne " . ($i + 1) . " : " . $e->getMessage();
        }
    }

    echo json_encode([
        'success' => empty($errors),
        'message' => "Import terminé : $inserted inséré(s).",
        'imported' => $inserted,
        'inserted_names' => $insertedNames,
        'warnings' => $warnings,
        'errors' => $errors
    ]);
    

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function cleanValue($v) {
    $v = trim((string)$v);
    return $v === '' ? null : $v;
}

function cleanCoordinate($v) {
    if ($v === null || trim($v) === '') return null;
    $num = (float) $v;
    return ($num >= -180 && $num <= 180) ? $num : null;
}

function cleanEmail($v, $rowIndex, &$warnings) {
    $v = trim((string)$v);
    if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
        $warnings[] = "Ligne " . ($rowIndex + 1) . " : email invalide ($v)";
        return null;
    }
    return $v === '' ? null : $v;
}
