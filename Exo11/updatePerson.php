<?php
// [Slides 80-81, 98] Configuration de la connexion au serveur SGBD MySQL
$host = "localhost";
$port = 3306;
$user = "root";
$password = ""; 
$dbname = "db_persons";

// [Slide 69] Vérification de la méthode HTTP POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // [Slides 97-98] Récupération des valeurs du formulaire (y compris l'id pour cibler la ligne)
    $id = $_POST["valId"];
    $nom = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = $_POST["valPoints"];

    try {
        // [Slide 98] Construction du DSN et instanciation de PDO
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // [Slides 46, 98] Requête SQL (LMD) paramétrée pour modifier une ligne précise (WHERE id = :id)
        $sql = "UPDATE person SET firstname = :prenom, lastname = :nom, points = :points WHERE id = :id";
        // [Slide 98] Préparation de la requête paramétrée
        $stmt = $pdo->prepare($sql);

        // [Slides 98-99] Exécution de la requête avec les nouvelles valeurs
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':points' => $points,
            ':id' => $id
        ]);

        // [Slides 98-99] Redirection vers la page d'affichage après mise à jour
        header("Location: persons.php");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de la mise à jour : " . $e->getMessage());
    }
} else {
    header("Location: formUpdate.php");
    exit();
}
?>