<?php
// [Slides 80-81, 103] Configuration de la connexion au SGBD MySQL
$host = "localhost";
$port = 3306;
$user = "root";
$password = "";
$dbname = "db_persons";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // [Slides 102-103] Récupération de la clé primaire (id) envoyée par le formulaire
    $id = $_POST["valId"];

    try {
        // [Slide 103] Data Source Name (DSN) et création de l'instance PDO
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // [Slides 46, 103] Requête SQL (LMD) paramétrée pour supprimer la ligne ciblée par son id
        $sql = "DELETE FROM person WHERE id = :id";
        // [Slide 103] Préparation et exécution de la requête
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        // [Slide 103] Redirection vers la page principale après suppression
        header("Location: index.php");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    header("Location: formDelete.php");
    exit();
}
?>