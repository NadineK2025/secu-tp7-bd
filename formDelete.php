<?php
/* ==========================================================
   formDelete.php : formulaire de suppression (Exo 15 / Exo 16)
   Envoie l'id en POST vers deletePerson.php
   ========================================================== */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container etroit">
    <!-- Formulaire : action et méthode imposées par l'énoncé -->
    <form action="deletePerson.php" method="POST">
        <p>
            <label for="form_id">id:</label>
            <!-- id de la personne à supprimer -->
            <input type="number" name="valId" id="form_id" min="1" required>
        </p>
        <div class="boutons-form">
            <button type="submit" class="btn btn-supprimer">Supprimer</button>
            <!-- Annuler : retour à la page principale -->
            <a class="btn btn-annuler" href="index.html">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>
