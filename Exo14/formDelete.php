<?php

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire de suppression</title>
</head>
<body>

    <form action="deletePerson.php" method="POST">
       <div> <label for="form_id">id :</label>
        <input type="number" name="valId" id="form_id" required></div>
        

        <input type="submit" value="Supprimer">
    </form>
</body>
</html>