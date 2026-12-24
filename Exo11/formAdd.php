<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 13 - Insertion</title>
</head>
<body>
    <!-- [Slides 69, 90] Formulaire envoyant les données saisies au serveur via HTTP POST vers addPerson.php -->
    <form action="addPerson.php" method="POST">

        <!-- [Slide 90] Champ Nom lié à $_POST['valNom'] -->
        <div>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" required>
        </div>
         
        <!-- [Slide 90] Champ Prénom lié à $_POST['valPrenom'] -->
        <div>
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom" required>
        </div>

        <!-- [Slide 90] Champ Points lié à $_POST['valPoints'] -->
        <div>
            <label for="form_points">Points:</label>
            <input type="number" step="any" name="valPoints" id="form_points" required>
        </div>

        <button type="submit">Insérer</button>
    </form>
</body>
</html>