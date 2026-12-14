<?php
/* ==========================================================
   dataJson.php : bouton "Console Tableau" (Exo 16)
   Lit la table person et la renvoie au format JSON.
   - dataJson.php          : page lisible + affichage dans la console du navigateur
                             + bouton Retour vers index.html
   - dataJson.php?raw=1    : JSON brut (Content-Type: application/json)
   ========================================================== */
mysqli_report(MYSQLI_REPORT_OFF);

$data   = [];   // tableau de personnes
$erreur = "";

// Connexion (paramètres imposés par le TP)
$conn = @new mysqli("localhost", "root", "", "db_persons", 3306);
if ($conn->connect_error) {
    $erreur = "Connexion impossible : " . $conn->connect_error;
} else {
    $conn->set_charset("utf8mb4");
    $res = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            // Conversion des types pour un JSON propre (nombres et non chaînes)
            $data[] = [
                "id"     => (int) $row["id"],
                "nom"    => $row["nom"],
                "prenom" => $row["prenom"],
                "points" => (float) $row["points"]
            ];
        }
        $res->free();
    } else {
        $erreur = "Erreur de lecture : " . $conn->error;
    }
    $conn->close();
}

// Encodage JSON (accents conservés, mise en forme lisible)
$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// Mode JSON brut : utile pour un appel AJAX / fetch
if (isset($_GET["raw"])) {
    header("Content-Type: application/json; charset=utf-8");
    if ($erreur !== "") { http_response_code(500); echo json_encode(["erreur" => $erreur]); }
    else                { echo $json; }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="titre">Console Tableau</h1>

    <?php if ($erreur !== ""): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php else: ?>
        <!-- Affichage du JSON dans la page -->
        <pre class="json" id="jsonOut"><?= htmlspecialchars($json) ?></pre>
    <?php endif; ?>

    <div class="actions">
        <!-- Retour vers la page principale -->
        <a class="btn btn-retour" href="index.html">Retour</a>
    </div>
</div>

<script>
    // Affichage du tableau dans la console du navigateur (F12), comme au TP6
    // json_encode produit du JSON valide : on peut l'insérer tel quel comme littéral JS
    var persons = <?= $erreur === "" ? $json : "[]" ?>;
    console.table(persons);
</script>
</body>
</html>
