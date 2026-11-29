<?php
if (!defined('APP_SECURE')) die('Accès interdit.');

class Vue_menu_nav {
    private $affichage = '';

    public function __construct() {
        $this->affichage .= '<a href="index.php?module=offre&action=liste">Offres</a>';
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'commercant') {
            $this->affichage .= '<a href="index.php?module=offre&action=publier">Publier une offre</a>';
        }
    }

    public function getAffichage() {
        return $this->affichage;
    }
}
?>
