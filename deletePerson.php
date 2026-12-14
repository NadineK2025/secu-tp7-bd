<?php
/* ==========================================================
   deletePerson.php : traitement de la suppression (Exo 15 / Exo 16)
   Récupère valId envoyé par formDelete.php, supprime la ligne
   correspondante de db_persons.person puis redirige vers index.html
   ========================================================== */
mysqli_report(MYSQLI_REPORT_OFF);

/* Affiche une page d'erreur minimale puis arrête le script */
function arreter($message) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">'
       . '<link rel="stylesheet" href="style.css"><title>Erreur</title></head><body>'
       . '<div class="container etroit"><div class="erreur" style="margin:0 0 16px">'
       . htmlspecialchars($message) . '</div>'
       . '<a class="btn btn-annuler" href="formDelete.php">Retour au formulaire</a></div></body></html>';
    exit;
}

// Le script n'accepte que la méthode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formDelete.php");
    exit;
}

// Récupération et validation de l'id
$id = trim($_POST["valId"] ?? "");
if (!ctype_digit($id) || (int) $id < 1) arreter("L'id doit être un entier positif.");
$id = (int) $id;

// Connexion (paramètres imposés par le TP)
$conn = @new mysqli("localhost", "root", "", "db_persons", 3306);
if ($conn->connect_error) arreter("Connexion impossible : " . $conn->connect_error);
$conn->set_charset("utf8mb4");

// Requête préparée : suppression de la ligne qui a cet id
$stmt = $conn->prepare("DELETE FROM person WHERE id = ?");
if (!$stmt) arreter("Erreur de préparation : " . $conn->error);

$stmt->bind_param("i", $id);
if (!$stmt->execute()) arreter("Erreur de suppression : " . $stmt->error);

// affected_rows = 0 : aucune ligne avec cet id
if ($stmt->affected_rows === 0) {
    $stmt->close();
    $conn->close();
    arreter("Aucune personne avec l'id $id.");
}

$stmt->close();
$conn->close();

// Redirection vers la page principale
header("Location: index.html");
exit;
