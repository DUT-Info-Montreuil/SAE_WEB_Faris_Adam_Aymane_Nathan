<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('cont_connexion.php');

class Mod_connexion {
    private $controleur;

    public function __construct() {
        $this->controleur = new Cont_connexion();
    }

    public function exec() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'accueil';
        switch ($action) {
            case 'accueil':
                $this->controleur->ecran_accueil();
                break;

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
                $this->controleur->ecran_accueil();
                break;
        }
    }

    public function print_content() {
        return $this->controleur->print_content();
    }
}