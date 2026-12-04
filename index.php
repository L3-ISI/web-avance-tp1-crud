<?php
// R : lister les étudiants, avec recherche par nom
require 'db.php';

// Recherche : ?q=... dans l'URL (vide = pas de filtre)
$q = trim($_GET['q'] ?? '');

if ($q === '') {
    // query() suffit : aucune donnée venant de l'utilisateur dans la requête
    $etudiants = $pdo->query('SELECT * FROM etudiants ORDER BY nom')->fetchAll();
} else {
    // ILIKE = LIKE sans tenir compte des majuscules (spécifique à PostgreSQL).
    // % et _ sont des jokers pour LIKE : on les échappe dans la saisie,
    // sinon chercher « % » afficherait tout le monde.
    $motif = '%' . addcslashes($q, '%_\\') . '%';
    $stmt = $pdo->prepare('SELECT * FROM etudiants WHERE nom ILIKE ? ORDER BY nom');
    $stmt->execute([$motif]);
    $etudiants = $stmt->fetchAll();
}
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

<!-- GET : la recherche est dans l'URL (favori, partage, F5 sans risque) -->
<form method="get" class="recherche">
    <!-- aria-label : nom du champ pour les lecteurs d'écran (pas de <label> visible) -->
    <input type="search" name="q" placeholder="Rechercher par nom"
           aria-label="Rechercher par nom" value="<?= htmlspecialchars($q) ?>">
    <button>Rechercher</button>
    <?php if ($q !== ''): ?>
        <a href="index.php">Effacer</a>
    <?php endif; ?>
</form>

<?php if (!$etudiants): ?>
    <p><?= $q === '' ? 'Aucun étudiant.' : 'Aucun étudiant trouvé pour « ' . htmlspecialchars($q) . ' ».' ?></p>
<?php else: ?>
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
<?php endif; ?>
</body>
</html>
