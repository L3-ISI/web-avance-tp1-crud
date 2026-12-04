<?php
// U : modifier un étudiant
// En GET : on affiche le formulaire pré-rempli. En POST : on valide puis on enregistre.
require 'db.php';
require 'validation.php';

// L'id arrive dans l'URL (edit.php?id=3) : on le force en entier
$id = (int) ($_GET['id'] ?? 0);

// On vérifie d'abord que l'étudiant existe (en GET comme en POST)
$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
$stmt->execute([$id]);
$etudiant = $stmt->fetch(); // false si aucun étudiant n'a cet id

if (!$etudiant) {
    http_response_code(404);
    exit('Étudiant introuvable');
}

$data = lireEtudiant($etudiant); // premier affichage : valeurs actuelles
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = lireEtudiant($_POST);
    $erreurs = validerEtudiant($data);

    if (!$erreurs) {
        try {
            // Requête préparée, comme pour l'INSERT : l'id passe aussi par un ?
            $stmt = $pdo->prepare(
                'UPDATE etudiants
                 SET matricule = ?, nom = ?, prenom = ?, email = ?, niveau = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                $data['matricule'], $data['nom'],
                $data['prenom'], $data['email'],
                $data['niveau'], $id,
            ]);

            // Post-Redirect-Get
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            // Doublon -> message ; toute autre erreur SQL est relancée
            $erreurs = erreurDoublon($ex) ?? throw $ex;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Modifier un étudiant</h1>

<?php require '_form.php'; ?>

<a href="index.php">Retour à la liste</a>
</body>
</html>
