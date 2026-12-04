<?php
// D : supprimer un étudiant
// Uniquement en POST : un simple lien (GET) pourrait être déclenché par erreur
// (préchargement du navigateur, robot, clic involontaire).
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Méthode non autorisée
    exit('Suppression uniquement par formulaire');
}

$stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
$stmt->execute([(int) ($_POST['id'] ?? 0)]);

// Post-Redirect-Get
header('Location: index.php');
exit;
