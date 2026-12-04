<?php
// Validation côté serveur, partagée par create.php et edit.php.
// Les attributs HTML (required, maxlength...) se contournent : seul ce contrôle compte.

const NIVEAUX = ['L1', 'L2', 'L3'];

// Récupère les 5 champs, sans les espaces autour (trim)
function lireEtudiant(array $source): array
{
    $data = [];
    foreach (['matricule', 'nom', 'prenom', 'email', 'niveau'] as $champ) {
        $data[$champ] = trim((string) ($source[$champ] ?? ''));
    }
    return $data;
}

// Renvoie [champ => message] ; tableau vide si tout est valide
function validerEtudiant(array $d): array
{
    $erreurs = [];

    // Longueurs max = celles des colonnes dans schema.sql
    $longueurs = ['matricule' => 20, 'nom' => 100, 'prenom' => 100, 'email' => 150];
    foreach ($longueurs as $champ => $max) {
        if ($d[$champ] === '') {
            $erreurs[$champ] = "Le champ $champ est obligatoire.";
        } elseif (mb_strlen($d[$champ]) > $max) {
            $erreurs[$champ] = "Le champ $champ dépasse $max caractères.";
        }
    }

    if (!isset($erreurs['email']) && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "L'email n'est pas valide.";
    }

    // true : comparaison stricte, pas de conversion de type
    if (!in_array($d['niveau'], NIVEAUX, true)) {
        $erreurs['niveau'] = 'Le niveau doit être L1, L2 ou L3.';
    }

    return $erreurs;
}

// Contrainte UNIQUE violée (code PostgreSQL 23505) -> message lisible.
// Renvoie null si l'erreur est d'une autre nature.
function erreurDoublon(PDOException $ex): ?array
{
    if ($ex->getCode() !== '23505') {
        return null;
    }
    // Le message de PostgreSQL contient le nom de la contrainte violée
    return str_contains($ex->getMessage(), 'etudiants_email_key')
        ? ['email' => 'Cet email est déjà utilisé.']
        : ['matricule' => 'Ce matricule est déjà utilisé.'];
}
