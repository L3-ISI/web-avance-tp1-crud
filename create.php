<?php
// C : créer un étudiant
// En GET : on affiche le formulaire. En POST : on valide puis on enregistre.
require 'db.php';
require 'validation.php';

$data = lireEtudiant([]); // champs vides au premier affichage
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = lireEtudiant($_POST);
    $erreurs = validerEtudiant($data);

    if (!$erreurs) { // on n'écrit en base que si tout est valide
        try {
            // Requête préparée : les valeurs ne sont jamais collées dans le SQL (anti-injection)
            $stmt = $pdo->prepare(
                'INSERT INTO etudiants (matricule, nom, prenom, email, niveau)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $data['matricule'], $data['nom'],
                $data['prenom'], $data['email'],
                $data['niveau'],
            ]);

            // Post-Redirect-Get : un F5 ne recrée pas l'étudiant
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
    <title>Nouvel étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Nouvel étudiant</h1>

<?php require '_form.php'; ?>

<a href="index.php">Retour à la liste</a>
</body>
</html>
