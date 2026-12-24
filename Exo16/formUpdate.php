<?php
// Page contenant le formulaire HTML de mise à jour
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire de mise à jour</title>
</head>
<body>
    <!-- [Slides 69, 97] Envoi des nouvelles valeurs au serveur via HTTP POST vers updatePerson.php -->
    <form action="updatePerson.php" method="POST">
        <!-- [Slides 20-21, 97] Clé primaire (id) de la ligne à modifier -->
        <div><label for="form_id">id :</label>
        <input type="number" name="valId" id="form_id" required></div>
        

        <!-- [Slide 97] Nouvelles valeurs des colonnes -->
       <div> <label for="form_nom">Nom :</label>
        <input type="text" name="valNom" id="form_nom" required></div>
        

        <div><label for="form_prenom">Prénom :</label>
        <input type="text" name="valPrenom" id="form_prenom" required></div>
        

        <div><label for="form_points">Points :</label>
        <input type="number" step="any" name="valPoints" id="form_points" required></div>
        

        <input type="submit" value="Edit">
    </form>
</body>
</html>