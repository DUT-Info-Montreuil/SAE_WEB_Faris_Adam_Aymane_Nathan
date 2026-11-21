<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('vue_connexion.php');
require_once('modele_connexion.php');

class Cont_connexion {
    private $modele;
    private $vue;

    public function __construct() {
        $this->modele = new Modele_connexion();
        $this->vue = new Vue_connexion();
    }

    public function index() {
        $this->vue->message("Module connexion : à faire.");
    }

    public function print_content() {
        return $this->vue->close_buffer();
    }
}
?>