<?php
// [Slides 80-81, 91] Configuration des paramètres de connexion au serveur logique SGBD MySQL
$host = 'localhost';    // [Slides 58, 65] Machine locale (127.0.0.1)
$port = 3306;           // [Slides 64-65] Port par défaut sur lequel écoute MySQL
$dbname = 'db_persons'; // Nom de la base de données cible
$user = 'root';         // [Slide 81] Utilisateur par défaut
$password = '';         // [Slide 81] Mot de passe vide par défaut

// [Slide 69] Vérification que les données ont bien été envoyées via la méthode HTTP POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // [Slides 90-91] Récupération des valeurs saisies dans le formulaire HTML (attributs "name")
    $nom =$_POST['valNom'] ?? '';
    $prenom =$_POST['valPrenom'] ?? '';
    $points =$_POST['valPoints'] ?? 0;

    try {
        // [Slides 80, 91] Construction du DSN (Data Source Name) pour le connecteur PHP-MySQL
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        // [Slides 77, 82, 91] Instanciation de l'objet PDO pour se connecter au SGBD MySQL
        $pdo = new PDO($dsn,$user, $password);$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // [Slides 46, 91] Construction de la requête SQL (LMD) paramétrée pour l'insertion
        $sql = "INSERT INTO person (firstname, lastname, points) VALUES (:nom, :prenom, :points)";
        // [Slide 91] Préparation de la requête paramétrée avec PDO
        $stmt = $pdo->prepare($sql);

        // [Slide 91] Exécution de la requête en liant les paramètres aux valeurs du formulaire
        // Note : attention à l'inversion entre firstname (:nom) et lastname (:prenom) dans votre requête
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':points' => $points
        ]);

        // [Slides 93-94] Redirection vers la page d'affichage après insertion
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