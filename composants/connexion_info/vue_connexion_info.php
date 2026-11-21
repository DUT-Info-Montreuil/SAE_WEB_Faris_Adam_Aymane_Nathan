<?php
if (!defined('APP_SECURE')) die('Accès interdit.');

class Vue_connexion_info {
    private $affichage = '';

    public function __construct() {
        if (isset($_SESSION['login'])) {
            $this->affichage = '<span>' . htmlspecialchars($_SESSION['login']) . '</span>';
        } else {
            $this->affichage = '<span>Visiteur</span>';
        }
    }

    public function getAffichage() {
        return $this->affichage;
    }
}
?>
