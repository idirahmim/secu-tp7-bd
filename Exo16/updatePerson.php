<?php
$host = "localhost";
$port = 3306;
$user = "root";
$password = "";
$dbname = "db_persons";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["valId"];
    $nom = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = $_POST["valPoints"];

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "UPDATE person SET lastname = :nom, firstname = :prenom, points = :points WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':points' => $points,
            ':id' => $id
        ]);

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