<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('vue_reservation.php');
require_once('modele_reservation.php');

class Cont_reservation {
    private $modele;
    private $vue;

    public function __construct() {
        $this->modele = new Modele_reservation();
        $this->vue = new Vue_reservation();
    }

    public function index() {
        $this->vue->message("Module reservation : à faire.");
    }

    public function print_content() {
        return $this->vue->close_buffer();
    }
}
?>