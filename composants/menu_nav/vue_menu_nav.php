<?php
if (!defined('APP_SECURE')) die('Accès interdit.');

class Vue_menu_nav {
    private $affichage = '';

    public function __construct() {
        $this->affichage .= '<a href="index.php?module=offre&action=liste">Offres</a>';
        // Les autres liens (réservations, publier une offre...) sont ajoutés par chaque membre
        // selon $_SESSION['role'] (habitant / commercant / admin).
    }

    public function getAffichage() {
        return $this->affichage;
    }
}
?>
