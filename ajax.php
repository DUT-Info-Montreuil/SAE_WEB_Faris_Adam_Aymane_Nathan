<?php

define('APP_SECURE', true);

require_once __DIR__ . '/connexion.php';
require_once __DIR__ . '/modules/mod_offre/modele_offre.php';

header('Content-Type: application/json; charset=utf-8');

if (($_GET['module'] ?? '') !== 'offre' || ($_GET['action'] ?? '') !== 'liste') {
    http_response_code(404);
    echo json_encode(['erreur' => 'Action inconnue.']);
    exit;
}

$motCle = filter_input(INPUT_GET, 'recherche');
$motCle = is_string($motCle) ? trim($motCle) : '';
$categorie = filter_input(INPUT_GET, 'categorie');
$categorie = is_string($categorie) ? trim($categorie) : '';

connexion::initConnexion();

$modele = new Modele_offre();
$offres = $modele->getOffresDisponibles($motCle, $categorie);

echo json_encode(['offres' => $offres]);