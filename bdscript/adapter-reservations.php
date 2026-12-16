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

$db->exec('PRAGMA foreign_keys = ON');

$colonnes = $db->query('PRAGMA table_info(reservation)')
    ->fetchAll(PDO::FETCH_COLUMN, 1);

if (!in_array('prix_unitaire', $colonnes)) {
    $db->exec("
        ALTER TABLE reservation
        ADD COLUMN prix_unitaire REAL NOT NULL DEFAULT 0
        CHECK (prix_unitaire >= 0)
    ");
}

if (in_array('reference_achat', $colonnes)) {
    exit("Déjà à jour.");
}

$db->beginTransaction();

try {
    $sql = file_get_contents(
        __DIR__ . '/reservations-v2.sql'
    );

    $db->exec($sql);

    $db->commit();

    echo "Réservations mises à jour.";

} catch (Throwable $e) {

    $db->rollBack();

    throw $e;
}