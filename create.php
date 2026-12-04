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
</head>
<body>
<h1>Nouvel étudiant</h1>

<?php if ($erreurs): ?>
    <ul style="color: red">
        <?php foreach ($erreurs as $message): ?>
            <li><?= htmlspecialchars($message) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<!-- Pas d'action : le formulaire est renvoyé à create.php lui-même -->
<!-- required, maxlength, type="email" : confort pour l'utilisateur, pas une sécurité -->
<!-- value="..." : en cas d'erreur, les valeurs saisies sont réaffichées -->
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
