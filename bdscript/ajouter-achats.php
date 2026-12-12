<?php
if (PHP_SAPI !== 'cli') die('Commande réservée au terminal.');
$fichier = __DIR__ . '/../data/0gaspi.sqlite';
if (!is_file($fichier)) exit("Base introuvable.\n");
$pdo = new PDO('sqlite:' . $fichier);
$pdo->exec("
CREATE TABLE IF NOT EXISTS ligne_achat (
    reference TEXT NOT NULL,
    id_habitant INTEGER NOT NULL REFERENCES habitant(id_habitant),
    id_offre INTEGER NOT NULL,
    id_commercant INTEGER NOT NULL,
    nom_produit TEXT NOT NULL,
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    prix_centimes INTEGER NOT NULL CHECK (prix_centimes >= 0),
    date_achat TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (reference, id_offre)
);
");
echo "Table des achats prête.\n";
