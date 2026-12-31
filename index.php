<?php

declare(strict_types=1);

use mod_favori\Mod_favori;

session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

define('APP_SECURE', true);
require_once __DIR__ . '/connexion.php';
require_once __DIR__ . '/vue_generique.php';
require_once __DIR__ . '/composants/connexion_info/comp_connexion_info.php';
require_once __DIR__ . '/composants/menu_nav/comp_menu_nav.php';

connexion::initConnexion();

if (!isset($_GET['module']) && !isset($_SESSION['login'])) {
    $_GET['module'] = 'connexion';
    $_GET['action'] = 'accueil';
}

$module = (string) ($_GET['module'] ?? 'offre');
if ($module === 'accueil') {
    $module = 'offre';
    if (!isset($_GET['action'])) {
        $_GET['action'] = 'liste';
    }
}

$actionCourante = isset($_GET['action']) ? (string) $_GET['action'] : (($module === 'connexion') ? 'accueil' : '');

// Pas de menu de navigation sur l'accueil, la connexion et l'inscription
$masquerNavigation = ($module === 'connexion' && in_array($actionCourante, ['accueil', 'connexion', 'inscription'], true));

$template_content = '';

switch ($module) {
    case 'offre':
        require_once __DIR__ . '/modules/mod_offre/mod_offre.php';
        $mod = new Mod_offre();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    case 'connexion':
        require_once __DIR__ . '/modules/mod_connexion/mod_connexion.php';
        $mod = new Mod_connexion();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    case 'panier':
        require_once __DIR__ . '/modules/mod_panier/mod_panier.php';
        $mod = new Mod_panier();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    case 'favori':
        require_once __DIR__ . '/modules/mod_favori/mod_favori.php';
        $mod = new Mod_favori();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    case 'reservation':
        require_once __DIR__ . '/modules/mod_reservation/mod_reservation.php';
        $mod = new Mod_reservation();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    case 'admin':
        require_once __DIR__ . '/modules/mod_admin/mod_admin.php';
        $mod = new Mod_admin();
        $mod->exec();
        $template_content = $mod->print_content();
        break;

    case 'profil':
        require_once __DIR__ . '/modules/mod_profil/mod_profil.php';
        $module_courant = new Mod_profil();
        $module_courant->exec();
        $template_content = $module_courant->print_content();
        break;

    default:
        http_response_code(404);
        $template_content = '<p>Module inconnu.</p>';
        break;
}

$connexion_info = $masquerNavigation ? null : new Comp_connexion_info();
$menu_nav = $masquerNavigation ? null : new Comp_menu_nav();
require_once __DIR__ . '/template.php';