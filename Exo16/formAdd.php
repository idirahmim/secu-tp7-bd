<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 13 - Insertion</title>
</head>
<body>
    <form action="addPerson.php" method="POST">

       <div> <label for="form_nom">Nom:</label>
        <input type="text" name="valNom" id="form_nom" required></div>
         
       <div> <label for="form_prenom">Prénom:</label>
        <input type="text" name="valPrenom" id="form_prenom" required></div>

        <div><label for="form_points">Points:</label>
        <input type="number" step="any" name="valPoints" id="form_points" required></div>

        <button type="submit">Insérer</button>
    </form>
</body>
</html>