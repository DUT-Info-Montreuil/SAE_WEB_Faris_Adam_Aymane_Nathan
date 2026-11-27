<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('cont_connexion.php');

class Mod_connexion {
    private $controleur;

    public function __construct() {
        $this->controleur = new Cont_connexion();
    }

    public function exec() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'connexion';
        switch ($action) {
            case 'connexion':
                $this->controleur->form_connexion();
                break;

            case 'inscription':
                $this->controleur->form_inscription();
                break;

            case 'deconnexion':
                $this->controleur->deconnexion();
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
