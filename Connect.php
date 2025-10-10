<?php
$host = 'localhost';      // ou l’adresse IP du serveur (ex : 127.0.0.1)
$dbname = 'Dytaes_db';
$username = 'root';
$password = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Active le mode exception pour gérer les erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Facultatif : pour éviter certains bugs d'encodage
    $pdo->exec("SET NAMES 'utf8'");
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>