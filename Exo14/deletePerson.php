<?php
// [Slides 80-81, 103] Configuration de la connexion au serveur SGBD MySQL
$host = "localhost";
$port = 3306;
$user = "root";
$password = "";
$dbname = "db_persons";

// [Slide 69] Vérification de la méthode HTTP POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // [Slides 102-103] Récupération de la clé primaire (id) envoyée par le formulaire
    $id = $_POST["valId"];

    try {
        // [Slide 103] Construction du DSN et création de l'instance PDO
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // [Slides 46, 103] Requête SQL (LMD) paramétrée pour supprimer la ligne identifiée par son id
        $sql = "DELETE FROM person WHERE id = :id";
        // [Slide 103] Préparation de la requête paramétrée
        $stmt = $pdo->prepare($sql);
        // [Slide 103] Exécution de la requête avec la valeur de la clé primaire
        $stmt->execute([
            ':id' => $id
        ]);

        // [Slide 103] Redirection vers la page d'affichage après suppression
        header("Location: persons.php");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    header("Location: formDelete.php");
    exit();
}
?>