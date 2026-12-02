<?php

session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

define('APP_SECURE', true);
require_once('connexion.php');
require_once('vue_generique.php');
require_once('composants/connexion_info/comp_connexion_info.php');
require_once('composants/menu_nav/comp_menu_nav.php');

connexion::initConnexion();

if (!isset($_GET['module']) && !isset($_SESSION['login'])) {
    $_GET['module'] = 'connexion';
    $_GET['action'] = 'accueil';
}

$module = isset($_GET['module']) ? $_GET['module'] : 'offre';
$actionCourante = isset($_GET['action']) ? $_GET['action'] : (($module === 'connexion') ? 'accueil' : '');

// Pas de menu de navigation sur l'accueil, la connexion et l'inscription
$masquerNavigation = ($module === 'connexion' && in_array($actionCourante, ['accueil', 'connexion', 'inscription'], true));

switch ($module) {
    case 'offre':
        require_once('modules/mod_offre/mod_offre.php');
        $mod = new Mod_offre();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    case 'connexion':
        require_once('modules/mod_connexion/mod_connexion.php');
        $mod = new Mod_connexion();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    case 'reservation':
        require_once('modules/mod_reservation/mod_reservation.php');
        $mod = new Mod_reservation();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    default:
        http_response_code(404);
        $template_content = '<p>Module inconnu.</p>';
        break;
}

$connexion_info = $masquerNavigation ? null : new Comp_connexion_info();
$menu_nav = $masquerNavigation ? null : new Comp_menu_nav();
require_once('template.php');