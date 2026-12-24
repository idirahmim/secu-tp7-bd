<?php
/**
 * [Slides 5, 104-106] Mini-application de gestion des personnes avec persistance des données (CRUD)
 * [Slides 73-74, 88] À chaque actualisation, le serveur lit la BD MySQL et génère un tableau HTML dynamique.
 */

// [Slides 80-81] Paramètres de connexion au serveur SGBD MySQL
$host = 'localhost';    // [Slide 58] Serveur local
$port = 3306;           // [Slide 64] Port par défaut de MySQL
$dbname = 'db_persons';
$user = 'root';
$password = '';

$numero = 1;
$total = 0;
$persons = [];

try {
    // [Slides 77, 80, 82] Connexion au SGBD via le DSN et le connecteur PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // [Slides 46, 83-84] Requête de lecture (SELECT) et récupération en tableau associatif
    $sql = "SELECT id, lastname, firstname, points FROM person";
    $stmt = $pdo->query($sql);
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion ou de requête : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <title>Gestion des personnes</title>
</head>
<body>

<div id="table_container">
    <!-- [Slides 74, 85-86] Tableau HTML généré dynamiquement à partir des lignes (tuples) de la BD -->
    <table>
        <thead>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // [Slides 84-86] Parcours des résultats pour créer une balise <tr> par enregistrement
            foreach ($persons as $infos) {
                echo '<tr class="row">';
                echo '<td class="col_number">' . htmlspecialchars($infos["id"]) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($infos["firstname"]) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($infos["lastname"]) . '</td>';
                echo '<td class="col_number">' . htmlspecialchars($infos["points"]) . '</td>';
                echo '</tr>';

                $total += (float)$infos["points"];
            }

            $ligne = count($persons);
            ?>
        </tbody>
    </table>

    <!-- Résumé dynamique du nombre de lignes et du total des points -->
    <div id="container_summary">
        <p id="p1"><?php echo $ligne . " ligne(s)"; ?></p>
        <p id="p2"></p>
        <p id="p3"><?php echo "Total point(s) = " . $total; ?></p>
    </div>

    <!-- [Slides 104-106] Boutons d'accès aux différentes opérations CRUD -->
    <div class="but-cont">
        <a href="dataJson.php"><button type="button" class="console">Console Tableau</button></a>
        <a href="formDelete.php"><button type="button" class="supp">Supprimer</button></a> <!-- DELETE -->
        <a href="formUpdate.php"><button type="button" class="modif">Modifier</button></a> <!-- UPDATE -->
        <a href="formAdd.php"><button type="button" class="aj">Ajouter</button></a>       <!-- CREATE -->
    </div>
</div>

</body>
</html>