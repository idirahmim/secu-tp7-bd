<?php
$host = "localhost";
$port = 3306;
$user = "root";
$password = "";
$dbname = "db_persons";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["valId"];

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "DELETE FROM person WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id
        ]);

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