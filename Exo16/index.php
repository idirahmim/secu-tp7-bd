<?php
/**
 * Exercice 16 : Page principale (Mini-App)
 * Récupère toutes les personnes depuis la base de données MySQL db_persons
 * et les affiche dans un tableau HTML avec le total des lignes et des points.
 */

// Paramètres de connexion au serveur SGBD MySQL
$host = 'localhost';
$port = 3306;
$dbname = 'db_persons';
$user = 'root';
$password = ''; // Reste vide

// Initialisation des compteurs
$numero = 1;
$total = 0;
$persons = [];

try {
    // Connexion à la base de données avec PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Requête pour récupérer toutes les personnes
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
    <!-- Utilisation de ton fichier CSS (pense à le renommer style.css si le prof l'exige) -->
    <link rel="stylesheet" href="style1.css">
    <title>Gestion des personnes</title>
</head>
<body>

<div id="table_container">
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
            // Boucle pour afficher chaque personne récupérée de MySQL
            foreach ($persons as $infos) {
                echo '<tr class="row">';
                echo '<td class="col_number">' . htmlspecialchars($infos["id"]) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($infos["firstname"]) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($infos["lastname"]) . '</td>';
                echo '<td class="col_number">' . htmlspecialchars($infos["points"]) . '</td>';
                echo '</tr>';

                // Calcul cumulatif du total des points
                $total += (float)$infos["points"];
            }

            // Nombre total de lignes récupérées
            $ligne = count($persons);
            ?>
        </tbody>
    </table>

    <!-- Résumé : nombre de lignes et total des points -->
    <div id="container_summary">
        <p id="p1"><?php echo $ligne . " ligne(s)"; ?></p>
        <p id="p2"></p>
        <p id="p3"><?php echo "Total point(s) = " . $total; ?></p>
    </div>

    <!-- Boutons d'action de la Mini-App -->
    <div class="but-cont">
        <a href="dataJson.php"><button type="button" class="console">Console Tableau</button></a>
        <a href="formDelete.php"><button type="button" class="supp">Supprimer</button></a>
        <a href="formUpdate.php"><button type="button" class="modif">Modifier</button></a>
        <a href="formAdd.php"><button type="button" class="aj">Ajouter</button></a>
    </div>
</div>

</body>
</html>