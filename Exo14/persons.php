<?php
// [Slides 80-81] Paramètres de connexion au serveur SGBD MySQL
$host = 'localhost';    // [Slide 58] Serveur local
$port = 3306;           // [Slide 64] Port par défaut de MySQL
$dbname = 'db_persons';
$user = 'root';
$password = '';

try {
    // [Slides 77, 80, 82] Construction du DSN et connexion au SGBD via le connecteur PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // [Slides 46, 83] Requête SQL (LMD) de sélection pour lire toutes les lignes de la table person
    $sql = "SELECT id, lastname, firstname, points FROM person";
    // [Slide 84] Exécution directe de la requête de lecture
    $stmt = $pdo->query($sql);
    // [Slide 84] Récupération de tous les résultats sous forme de tableau associatif
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion ou de requête : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>
    <h2>Result:</h2>

    <!-- [Slides 74, 85-86] Tableau HTML généré dynamiquement à partir des lignes (tuples) de la BD -->
    <table border="2" cellpadding="6" cellspacing="0">
        <tbody>
            <?php
            // [Slides 84-86] Parcours des résultats pour créer une balise <tr> par enregistrement
            foreach ($persons as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['lastname']); ?></td>
                    <td><?php echo htmlspecialchars($row['firstname']); ?></td>
                    <td><?php echo htmlspecialchars($row['points']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>