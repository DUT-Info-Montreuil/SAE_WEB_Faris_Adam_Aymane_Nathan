<?php

if (PHP_SAPI !== 'cli') {
    exit;
}

$fichier = __DIR__ . '/../data/0gaspi.sqlite';

if (!is_file($fichier)) {
    exit("Base introuvable.");
}

$db = new PDO('sqlite:' . $fichier);

$db->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$colonnes = $db->query('PRAGMA table_info(avis)')
    ->fetchAll(PDO::FETCH_COLUMN, 1);

if (!in_array('id_reservation', $colonnes)) {

    $db->exec('
        ALTER TABLE avis
        ADD COLUMN id_reservation INTEGER
        REFERENCES reservation(id_reservation)
        ON DELETE SET NULL
    ');
}

$db->exec('
    CREATE UNIQUE INDEX IF NOT EXISTS avis_reservation
    ON avis(id_reservation)
');

echo "Table avis à jour.";