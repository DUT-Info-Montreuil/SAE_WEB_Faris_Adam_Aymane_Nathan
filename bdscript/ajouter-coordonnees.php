<?php

// Pour une base déjà créée : ajoute la position des commerces (carte OpenStreetMap).
// Usage : php bdscript/ajouter-coordonnees.php

if (PHP_SAPI !== 'cli') {
    exit;
}

$fichier = __DIR__ . '/../data/0gaspi.sqlite';

if (!is_file($fichier)) {
    exit("Base introuvable.\n");
}

$pdo = new PDO('sqlite:' . $fichier);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$colonnes = array_column($pdo->query('PRAGMA table_info(commercant)')->fetchAll(PDO::FETCH_ASSOC), 'name');

$pdo->beginTransaction();

if (!in_array('latitude', $colonnes, true)) {
    $pdo->exec('ALTER TABLE commercant ADD COLUMN latitude REAL CHECK (latitude BETWEEN -90 AND 90)');
}

if (!in_array('longitude', $colonnes, true)) {
    $pdo->exec('ALTER TABLE commercant ADD COLUMN longitude REAL CHECK (longitude BETWEEN -180 AND 180)');
}

// Positions de test pour les deux commerces du jeu de données
$pdo->exec("
    UPDATE commercant SET latitude = 48.8625, longitude = 2.4435
    WHERE email = 'sophie@test.fr' AND latitude IS NULL
");
$pdo->exec("
    UPDATE commercant SET latitude = 48.8588, longitude = 2.4410
    WHERE email = 'primeur@test.fr' AND latitude IS NULL
");

$pdo->commit();

echo "Positions ajoutées.\n";
