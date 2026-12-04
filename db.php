<?php
// Connexion à PostgreSQL : le seul code partagé, inclus par chaque page avec require.
// Les identifiants sont dans .env (non commité), comme dans Laravel.
// __DIR__ = dossier de db.php : le .env est trouvé quelle que soit la page qui inclut.
// INI_SCANNER_RAW : les valeurs sont lues telles quelles (un ! ou un ~ dans le mot de passe reste intact).
$env = parse_ini_file(__DIR__ . '/.env', false, INI_SCANNER_RAW)
    or exit('Fichier .env manquant : copier .env.example en .env');

// Une variable d'environnement DB_NAME remplace celle du .env
// (utilisé par tests/test_crud.sh pour travailler sur une base de test séparée)
$env['DB_NAME'] = getenv('DB_NAME') ?: $env['DB_NAME'];

$pdo = new PDO(
    "pgsql:host={$env['DB_HOST']};port={$env['DB_PORT']};dbname={$env['DB_NAME']}",
    $env['DB_USER'], $env['DB_PASSWORD'],
    [
        // Une erreur SQL lève une exception au lieu d'échouer en silence
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // fetch() et fetchAll() renvoient des tableaux associatifs : $e['nom']
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
