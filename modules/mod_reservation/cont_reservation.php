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

    public function reserver() {
        // Seul un habitant connecté peut réserver
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'habitant') {
            $this->vue->message("Connectez-vous en tant qu'habitant pour réserver un panier.");
            return;
        }

        $idOffre = (int) (isset($_POST['id_offre']) ? $_POST['id_offre'] : 0);

        $id = $this->modele->reserver($_SESSION['id'], $idOffre);
        if (!$id) {
            $this->vue->message("Il n'y a plus de panier disponible.");
            return;
        }

        header('Location: index.php?module=reservation&action=confirmation&id=' . $id);
        exit;
    }

    public function confirmation() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'habitant') {
            $this->vue->message("Connectez-vous en tant qu'habitant.");
            return;
        }

        $id = (int) (isset($_GET['id']) ? $_GET['id'] : 0);
        $reservation = $this->modele->getReservation($id, $_SESSION['id']);
        if (!$reservation) {
            $this->vue->message("Réservation introuvable.");
            return;
        }
        $this->vue->confirmation($reservation);
    }

    public function print_content() {
        return $this->vue->close_buffer();
    }
}
?>