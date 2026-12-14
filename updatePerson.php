<?php
/* ==========================================================
   updatePerson.php : traitement de la mise à jour (Exo 14 / Exo 16)
   Récupère valId, valNom, valPrenom, valPoints envoyés par
   formUpdate.php, met à jour la ligne correspondante de
   db_persons.person puis redirige vers index.html
   ========================================================== */
mysqli_report(MYSQLI_REPORT_OFF);

/* Affiche une page d'erreur minimale puis arrête le script */
function arreter($message) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">'
       . '<link rel="stylesheet" href="style.css"><title>Erreur</title></head><body>'
       . '<div class="container etroit"><div class="erreur" style="margin:0 0 16px">'
       . htmlspecialchars($message) . '</div>'
       . '<a class="btn btn-annuler" href="formUpdate.php">Retour au formulaire</a></div></body></html>';
    exit;
}

// Le script n'accepte que la méthode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formUpdate.php");
    exit;
}

// Récupération et nettoyage des données du formulaire
$id     = trim($_POST["valId"]     ?? "");
$nom    = trim($_POST["valNom"]    ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = trim($_POST["valPoints"] ?? "");

// Validation côté serveur
if (!ctype_digit($id) || (int) $id < 1) arreter("L'id doit être un entier positif.");
if ($nom === "" || $prenom === "")      arreter("Le nom et le prénom sont obligatoires.");
if (mb_strlen($nom) > 20 || mb_strlen($prenom) > 20) arreter("Nom et prénom : 20 caractères maximum.");
if (!is_numeric($points))               arreter("Les points doivent être un nombre.");
$id     = (int) $id;
$points = (float) $points;

// Connexion (paramètres imposés par le TP)
$conn = @new mysqli("localhost", "root", "", "db_persons", 3306);
if ($conn->connect_error) arreter("Connexion impossible : " . $conn->connect_error);
$conn->set_charset("utf8mb4");

// Requête préparée : UPDATE de nom, prenom et points pour l'id donné
$stmt = $conn->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
if (!$stmt) arreter("Erreur de préparation : " . $conn->error);

$stmt->bind_param("ssdi", $nom, $prenom, $points, $id); // s,s,d(réel),i(entier)
if (!$stmt->execute()) arreter("Erreur de mise à jour : " . $stmt->error);

// Si aucune ligne n'existe avec cet id, on prévient l'utilisateur
$existe = ($stmt->affected_rows > 0);
$stmt->close();

if (!$existe) {
    // affected_rows = 0 peut aussi signifier "valeurs identiques" : on vérifie l'existence
    $chk = $conn->prepare("SELECT 1 FROM person WHERE id = ?");
    $chk->bind_param("i", $id);
    $chk->execute();
    $chk->store_result();
    $trouve = ($chk->num_rows > 0);
    $chk->close();
    if (!$trouve) { $conn->close(); arreter("Aucune personne avec l'id $id."); }
}
$conn->close();

// Redirection vers la page principale
header("Location: index.html");
exit;
