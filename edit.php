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
</head>
<body>
<h1>Modifier un étudiant</h1>

<?php if ($erreurs): ?>
    <ul style="color: red">
        <?php foreach ($erreurs as $message): ?>
            <li><?= htmlspecialchars($message) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<!-- Pas d'action : le formulaire revient à edit.php?id=... (l'URL garde l'id) -->
<form method="post">
    <label>Matricule
        <input name="matricule" required maxlength="20"
               value="<?= htmlspecialchars($data['matricule']) ?>">
    </label>
    <label>Nom
        <input name="nom" required value="<?= htmlspecialchars($data['nom']) ?>">
    </label>
    <label>Prénom
        <input name="prenom" required value="<?= htmlspecialchars($data['prenom']) ?>">
    </label>
    <label>Email
        <input type="email" name="email" required
               value="<?= htmlspecialchars($data['email']) ?>">
    </label>
    <label>Niveau
        <select name="niveau">
            <?php foreach (NIVEAUX as $n): ?>
                <!-- selected sur le niveau actuel de l'étudiant -->
                <option value="<?= $n ?>" <?= $data['niveau'] === $n ? 'selected' : '' ?>>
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
