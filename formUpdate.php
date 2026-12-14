<?php
/* ==========================================================
   formUpdate.php : formulaire de mise à jour (Exo 14 / Exo 16)
   Envoie les données en POST vers updatePerson.php
   ========================================================== */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container etroit">
    <!-- Formulaire : action et méthode imposées par l'énoncé -->
    <form action="updatePerson.php" method="POST">
        <p>
            <label for="form_id">id:</label>
            <!-- id de la personne à modifier -->
            <input type="number" name="valId" id="form_id" min="1" required>
        </p>
        <p>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" maxlength="20" required>
        </p>
        <p>
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
        </p>
        <p>
            <label for="form_points">Points:</label>
            <input type="number" step="any" name="valPoints" id="form_points" required>
        </p>
        <div class="boutons-form">
            <button type="submit" class="btn btn-modifier">Edit</button>
            <!-- Annuler : retour à la page principale -->
            <a class="btn btn-annuler" href="index.html">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>
