<?php
/* ==========================================================
   addPerson.php : traitement de l'insertion (Exo 13 / Exo 16)
   Récupère valNom, valPrenom, valPoints envoyés par formAdd.php,
   les insère dans db_persons.person puis redirige vers index.html
   ========================================================== */
mysqli_report(MYSQLI_REPORT_OFF);

/* Affiche une page d'erreur minimale puis arrête le script */
function arreter($message) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">'
       . '<link rel="stylesheet" href="style.css"><title>Erreur</title></head><body>'
       . '<div class="container etroit"><div class="erreur" style="margin:0 0 16px">'
       . htmlspecialchars($message) . '</div>'
       . '<a class="btn btn-annuler" href="formAdd.php">Retour au formulaire</a></div></body></html>';
    exit;
}

// Le script n'accepte que la méthode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formAdd.php");
    exit;
}

// Récupération et nettoyage des données du formulaire
$nom    = trim($_POST["valNom"]    ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = trim($_POST["valPoints"] ?? "");

// Validation côté serveur (ne jamais faire confiance au navigateur)
if ($nom === "" || $prenom === "")  arreter("Le nom et le prénom sont obligatoires.");
if (mb_strlen($nom) > 20 || mb_strlen($prenom) > 20) arreter("Nom et prénom : 20 caractères maximum.");
if (!is_numeric($points))           arreter("Les points doivent être un nombre.");
$points = (float) $points;

// Connexion (paramètres imposés : localhost, 3306, root, mot de passe vide)
$conn = @new mysqli("localhost", "root", "", "db_persons", 3306);
if ($conn->connect_error) arreter("Connexion impossible : " . $conn->connect_error);
$conn->set_charset("utf8mb4");

/* La colonne id est PRIMARY KEY sans AUTO_INCREMENT (schéma de l'exo 6) :
   on calcule donc le prochain id = MAX(id) + 1 directement dans la requête.
   Les "?" sont des paramètres liés : protection contre l'injection SQL. */
$stmt = $conn->prepare(
    "INSERT INTO person (id, nom, prenom, points)
     SELECT COALESCE(MAX(id), 0) + 1, ?, ?, ? FROM person"
);
if (!$stmt) arreter("Erreur de préparation : " . $conn->error);

$stmt->bind_param("ssd", $nom, $prenom, $points); // s=chaîne, d=réel
if (!$stmt->execute()) arreter("Erreur d'insertion : " . $stmt->error);

$stmt->close();
$conn->close();

// Redirection vers la page principale (affichage de la liste à jour)
header("Location: index.html");
exit;
