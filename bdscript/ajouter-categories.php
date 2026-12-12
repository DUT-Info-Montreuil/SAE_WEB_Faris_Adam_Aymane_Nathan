<?php

if (PHP_SAPI !== 'cli') {
    exit;
}

define('APP_SECURE', true);
require_once __DIR__ . '/../connexion.php';

$fichier = __DIR__ . '/../data/0gaspi.sqlite';

if (!is_file($fichier)) {
    exit("Base introuvable.\n");
}

$pdo = new PDO('sqlite:' . $fichier);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$colonnes = $pdo->query('PRAGMA table_info(offre)')->fetchAll(PDO::FETCH_ASSOC);

$pdo->beginTransaction();

if (!in_array('categorie', array_column($colonnes, 'name'), true)) {
    $pdo->exec('ALTER TABLE offre ADD COLUMN categorie TEXT');
}

$pdo->exec("
    UPDATE offre SET categorie = 'Boulangerie'
    WHERE categorie IS NULL AND nom_produit = 'Panier viennoiseries'
");

$pdo->exec("
    UPDATE offre SET categorie = 'Restauration'
    WHERE categorie IS NULL AND nom_produit = 'Sandwichs'
");

$pdo->commit();

echo "Catégories ajoutées.\n";