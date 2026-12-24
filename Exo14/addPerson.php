<?php
$host = 'localhost';
$port = 3306;
$dbname = 'db_persons';
$user = 'root';
$password = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['valNom'] ?? '';
    $prenom = $_POST['valPrenom'] ?? '';
    $points = $_POST['valPoints'] ?? 0;

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "INSERT INTO person (firstname, lastname, points) VALUES (:nom, :prenom, :points)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':points' => $points
        ]);

        header("Location: persons.php");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de l'insertion : " . $e->getMessage());
    }
} else {
    header("Location: formAdd.php");
    exit();
}
?>