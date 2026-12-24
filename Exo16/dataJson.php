<?php
// Indication au navigateur que la réponse HTTP sera au format JSON
header('Content-Type: application/json; charset=utf-8');

// [Slides 80-81] Configuration des paramètres de connexion au SGBD MySQL
$host = 'localhost';    // [Slide 58] Adresse locale
$port = 3306;           // [Slide 64] Port d'écoute MySQL
$dbname = 'db_persons';
$user = 'root';
$password = '';

try {
    // [Slides 80, 82] Création du DSN et instanciation du connecteur PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // [Slides 46, 83] Requête SQL (LMD) de sélection pour lire toutes les lignes de la table person
    $sql = "SELECT id, lastname, firstname, points FROM person";
    // [Slide 84] Exécution directe de la requête de lecture
    $stmt = $pdo->query($sql);
    // [Slide 84] Récupération de tous les résultats sous forme de tableau associatif
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Encodage du tableau PHP en JSON lisible pour la "Console Tableau"
    echo json_encode($persons, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>