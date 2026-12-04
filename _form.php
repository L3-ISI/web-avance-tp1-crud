<?php
// Formulaire étudiant partagé par create.php et edit.php (inclus avec require).
// Un fichier inclus voit les variables de la page qui l'inclut :
// il utilise ici $data (valeurs des champs) et $erreurs (messages).
// Le _ du nom signale qu'il n'est pas une page à ouvrir directement.

/** @var array $data */
/** @var array $erreurs */

if (!isset($data, $erreurs)) { // ouvert directement dans le navigateur
    http_response_code(404);
    exit;
}
?>
<?php if ($erreurs): ?>
    <ul class="erreurs">
        <?php foreach ($erreurs as $message): ?>
            <li><?= htmlspecialchars($message) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<!-- Pas d'action : le formulaire est renvoyé à la page qui l'affiche
     (create.php, ou edit.php?id=... qui garde l'id dans l'URL) -->
<!-- required, maxlength, type="email" : confort pour l'utilisateur, pas une sécurité -->
<!-- value="..." : valeurs actuelles, ou valeurs saisies en cas d'erreur -->
<form method="post" class="etudiant">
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
