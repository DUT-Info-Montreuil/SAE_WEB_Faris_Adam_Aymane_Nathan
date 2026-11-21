<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('cont_reservation.php');

class Mod_reservation {
    private $controleur;

    public function __construct() {
        $this->controleur = new Cont_reservation();
    }

    public function exec() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';
        switch ($action) {
            case 'index':
                $this->controleur->index();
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