<?php
if (!defined('APP_SECURE')) die('Accès interdit.');

class Vue_connexion_info {
    private $affichage = '';

    public function __construct() {
        if (isset($_SESSION['login'])) {
            $this->affichage = '
                <form method="post" action="index.php?module=connexion&action=deconnexion" class="d-flex align-items-center gap-2 m-0">
                    <span>' . htmlspecialchars($_SESSION['nom']) . ' (' . htmlspecialchars($_SESSION['role']) . ')</span>
                    <input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">
                    <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                </form>';
        } else {
            $this->affichage = '
                <span>
                    <a class="text-white me-3" href="index.php?module=connexion&action=connexion">Connexion</a>
                    <a class="text-white" href="index.php?module=connexion&action=inscription&type=habitant">Inscription</a>
                </span>';
        }
    }

    public function getAffichage() {
        return $this->affichage;
    }
}
?>
