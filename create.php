<?php
// C : créer un étudiant
// En GET : on affiche le formulaire. En POST : on enregistre.
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Requête préparée : les valeurs ne sont jamais collées dans le SQL (anti-injection)
    $stmt = $pdo->prepare(
        'INSERT INTO etudiants (matricule, nom, prenom, email, niveau)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $_POST['matricule'], $_POST['nom'],
        $_POST['prenom'], $_POST['email'],
        $_POST['niveau'],
    ]);

    // Post-Redirect-Get : un F5 ne recrée pas l'étudiant
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvel étudiant</title>
</head>
<body>
<h1>Nouvel étudiant</h1>

<!-- Pas d'action : le formulaire est renvoyé à create.php lui-même -->
<!-- required, maxlength, type="email" : confort pour l'utilisateur, pas une sécurité -->
<form method="post">
    <label>Matricule
        <input name="matricule" required maxlength="20">
    </label>
    <label>Nom <input name="nom" required></label>
    <label>Prénom <input name="prenom" required></label>
    <label>Email
        <input type="email" name="email" required>
    </label>
    <label>Niveau
        <select name="niveau">
            <option value="L1">L1</option>
            <option value="L2">L2</option>
            <option value="L3">L3</option>
        </select>
    </label>
    <button>Enregistrer</button>
</form>
<a href="index.php">Retour à la liste</a>
</body>
</html>
