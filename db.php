<?php
// Connexion à PostgreSQL : le seul code partagé, inclus par chaque page avec require.
// Mot de passe en dur : accepté en séance 1, corrigé en séance 3 (fichier de config).
$pdo = new PDO(
    'pgsql:host=localhost;dbname=smart_university',
    'postgres', 'secret',
    [
        // Une erreur SQL lève une exception au lieu d'échouer en silence
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // fetch() et fetchAll() renvoient des tableaux associatifs : $e['nom']
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
