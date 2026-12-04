<?php
// R : lister les étudiants
require 'db.php';

// query() suffit : aucune donnée venant de l'utilisateur dans la requête
$etudiants = $pdo
    ->query('SELECT * FROM etudiants ORDER BY nom')
    ->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Étudiants</h1>
<a href="create.php" class="btn">Ajouter</a>

<table>
    <tr>
        <th>Matricule</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Niveau</th>
        <th>Actions</th>
    </tr>
    <!-- Syntaxe alternative foreach: ... endforeach, plus lisible dans le HTML -->
    <?php foreach ($etudiants as $e): ?>
        <tr>
            <!-- htmlspecialchars à chaque affichage : protège contre le XSS -->
            <td><?= htmlspecialchars($e['matricule']) ?></td>
            <td><?= htmlspecialchars($e['nom']) ?></td>
            <td><?= htmlspecialchars($e['prenom']) ?></td>
            <td><?= htmlspecialchars($e['email']) ?></td>
            <td><?= htmlspecialchars($e['niveau']) ?></td>
            <td>
                <a href="edit.php?id=<?= $e['id'] ?>" class="btn">Modifier</a>
                <!-- formulaire POST : l'id part dans un champ caché -->
                <form method="post" action="delete.php" class="inline"
                      onsubmit="return confirm('Supprimer cet étudiant ?')">
                    <input type="hidden" name="id" value="<?= $e['id'] ?>">
                    <button class="btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
