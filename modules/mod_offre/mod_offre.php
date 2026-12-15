<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('cont_offre.php');

class Mod_offre {
    private $controleur;

    public function __construct() {
        $this->controleur = new Cont_offre();
    }

    public function exec() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'liste';

        switch ($action) {
            case 'acceuil':
            case 'tableau_bord':
                $this->controleur->acceuil();
                break;

            case 'liste':
                $this->controleur->liste();
                break;

            case 'detail':
                $this->controleur->detail();
                break;

            case 'publier':
                $this->controleur->publier();
                break;

            case 'mes_offres':
                $this->controleur->mes_offres();
                break;

            case 'modifier':
                $this->controleur->modifier();
                break;

            case 'supprimer':
                $this->controleur->supprimer();
                break;

            default:
                echo "<p>Action inconnue.</p>";
                break;
        }
    }

    public function print_content() {
        return $this->controleur->print_content();
    }
}
?>