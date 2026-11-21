<?php

if (PHP_SAPI !== 'cli') {
    die('Script en ligne de commande uniquement');
}

$fichier = __DIR__ . '/../data/0gaspi.sqlite';
if (is_file($fichier)) {
    unlink($fichier);
}
$pdo = new PDO('sqlite:' . $fichier);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
$pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));

echo "Base créée : $fichier\n";
