<?php
// Page contenant le formulaire HTML de suppression
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire de suppression</title>
</head>
<body>

    <!-- [Slides 69, 102] Envoi de l'id à supprimer au serveur via HTTP POST vers deletePerson.php -->
    <form action="deletePerson.php" method="POST">
        <!-- [Slides 20-21, 102] Saisie de la clé primaire (id) permettant d'identifier de façon unique la ligne -->
        <div>
            <label for="form_id">id :</label>
            <input type="number" name="valId" id="form_id" required>
        </div>

        <input type="submit" value="Supprimer">
    </form>
</body>
</html>