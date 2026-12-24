<?php
// [Slides 80-81, 98] Configuration de la connexion au SGBD MySQL
$host = "localhost";
$port = 3306;
$user = "root";
$password = "";
$dbname = "db_persons";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // [Slides 97-98] Récupération des valeurs du formulaire (y compris l'id pour cibler la ligne)
    $id = $_POST["valId"];
    $nom = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = $_POST["valPoints"];

    try {
        // [Slide 98] Data Source Name (DSN) et instanciation PDO
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // [Slides 46, 98] Requête SQL (LMD) paramétrée pour modifier une ligne précise (WHERE id = :id)
        $sql = "UPDATE person SET lastname = :nom, firstname = :prenom, points = :points WHERE id = :id";
        // [Slide 98] Préparation de la requête paramétrée
        $stmt = $pdo->prepare($sql);

        // [Slides 98-99] Exécution de la requête avec les nouvelles valeurs
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':points' => $points,
            ':id' => $id
        ]);

        // [Slides 98-99] Redirection vers la page principale
        header("Location: index.php");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de la mise à jour : " . $e->getMessage());
    }
} else {
    header("Location: formUpdate.php");
    exit();
}
?>