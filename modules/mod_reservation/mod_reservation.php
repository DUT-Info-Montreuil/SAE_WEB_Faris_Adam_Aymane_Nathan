<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('cont_reservation.php');

class Mod_reservation {
    private $controleur;

    public function __construct() {
        $this->controleur = new Cont_reservation();
    }

    public function exec() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'confirmation';
        switch ($action) {
            case 'publier_avis':
                $this->controleur->publierAvis();
                break;

            case 'liste':
                $this->controleur->liste();
                break;

            case 'achat':
                $this->controleur->achat();
                break;

            case 'reserver':
                $this->controleur->reserver();
                break;

            case 'confirmation':
                $this->controleur->confirmation();
                break;

            case 'valider_retrait':
                $this->controleur->valider_retrait();
                break;

            case 'confirmer_retrait':
                $this->controleur->confirmer_retrait();
                break;

            case 'historique':
                $this->controleur->historique();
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
