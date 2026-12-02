<?php
if (!defined('APP_SECURE')) die('Accès interdit.');

class Vue_connexion_info {
    private $affichage = '';

    public function __construct() {
        if (isset($_SESSION['login'])) {
            $this->affichage = '
                <form method="post" action="index.php?module=connexion&action=deconnexion"
                      class="d-flex flex-wrap align-items-center justify-content-end gap-2 m-0">
                    <span class="small text-truncate" style="max-width: 180px;">'
                . htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8')
                . ' (' . htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') . ')
                    </span>
                    <input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') . '">
                    <button type="submit" class="btn btn-outline-light btn-sm rounded-2">Déconnexion</button>
                </form>';
        } else {
            $this->affichage = '
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-outline-light btn-sm rounded-2" href="index.php?module=connexion&action=connexion">Connexion</a>
                    <a class="btn btn-light btn-sm rounded-2 text-success fw-medium" href="index.php?module=connexion&action=inscription&type=habitant">Inscription</a>
                </div>';
        }
    }

    public function getAffichage() {
        return $this->affichage;
    }
}