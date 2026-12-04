<?php
// U : modifier un étudiant
// En GET : on affiche le formulaire pré-rempli. En POST : on enregistre.
require 'db.php';

// L'id arrive dans l'URL (edit.php?id=3) : on le force en entier
$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Requête préparée, comme pour l'INSERT : l'id passe aussi par un ?
    $stmt = $pdo->prepare(
        'UPDATE etudiants
         SET matricule = ?, nom = ?, prenom = ?, email = ?, niveau = ?
         WHERE id = ?'
    );
    $stmt->execute([
        $_POST['matricule'], $_POST['nom'],
        $_POST['prenom'], $_POST['email'],
        $_POST['niveau'], $id,
    ]);

    // Post-Redirect-Get
    header('Location: index.php');
    exit;
}

// GET : on charge l'étudiant à modifier
$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
$stmt->execute([$id]);
$e = $stmt->fetch(); // false si aucun étudiant n'a cet id

if (!$e) {
    http_response_code(404);
    exit('Étudiant introuvable');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
</head>
<body>
<h1>Modifier un étudiant</h1>

<!-- Pas d'action : le formulaire revient à edit.php?id=... (l'URL garde l'id) -->
<form method="post">
    <label>Matricule
        <input name="matricule" required maxlength="20"
               value="<?= htmlspecialchars($e['matricule']) ?>">
    </label>
    <label>Nom
        <input name="nom" required value="<?= htmlspecialchars($e['nom']) ?>">
    </label>
    <label>Prénom
        <input name="prenom" required value="<?= htmlspecialchars($e['prenom']) ?>">
    </label>
    <label>Email
        <input type="email" name="email" required
               value="<?= htmlspecialchars($e['email']) ?>">
    </label>
    <label>Niveau
        <select name="niveau">
            <?php foreach (['L1', 'L2', 'L3'] as $n): ?>
                <!-- selected sur le niveau actuel de l'étudiant -->
                <option value="<?= $n ?>" <?= $e['niveau'] === $n ? 'selected' : '' ?>>
                    <?= $n ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button>Enregistrer</button>
</form>
<a href="index.php">Retour à la liste</a>
</body>
</html>
