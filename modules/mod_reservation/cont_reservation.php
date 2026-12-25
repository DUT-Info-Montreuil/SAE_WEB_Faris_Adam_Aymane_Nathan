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

    private function estCommercant() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'commercant';
    }

    public function achat() {

        $id = $_SESSION['id'] ?? 0;

        $reference = $_SESSION['dernier_achat'][$id] ?? '';

        if (($_SESSION['role'] ?? '') !== 'habitant'
            || !$reference) {

            $this->vue->message('Aucun achat à afficher.');

            return;
        }

        $codes = $this->modele->codesAchat(
            $reference,
            $id
        );

        $this->vue->achat($codes);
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

    public function valider_retrait() {
        if (!$this->estCommercant()) {
            $this->vue->message("Accès réservé aux commerçants.");
            return;
        }

        $code = isset($_POST['code']) ? strtoupper(trim($_POST['code'])) : '';
        if ($code === '') {
            $this->vue->formulaire_retrait();
            return;
        }

        $reservation = $this->modele->getReservationParCode($code, $_SESSION['id']);
        if (!$reservation) {
            $this->vue->formulaire_retrait("Code introuvable pour votre commerce.");
            return;
        }
        if ($reservation['statut'] === 'recuperee') {
            $this->vue->formulaire_retrait("Ce panier a déjà été retiré.");
            return;
        }
        if ($reservation['statut'] === 'annulee') {
            $this->vue->formulaire_retrait("Cette réservation a été annulée.");
            return;
        }

        // Validation directe, sans étape de confirmation
        if ($this->modele->validerRetrait((int) $reservation['id_reservation'], $_SESSION['id'])) {
            $this->vue->retrait_valide($reservation);
        } else {
            $this->vue->formulaire_retrait("Impossible de valider ce retrait.");
        }
    }

    public function confirmer_retrait() {
        if (!$this->estCommercant()) {
            $this->vue->message("Accès réservé aux commerçants.");
            return;
        }

        $id = (int) (isset($_POST['id_reservation']) ? $_POST['id_reservation'] : 0);
        if ($this->modele->validerRetrait($id, $_SESSION['id'])) {
            $this->vue->retrait_valide();
        } else {
            $this->vue->formulaire_retrait("Impossible de valider ce retrait.");
        }
    }

    public function historique() {
        if (!$this->estCommercant()) {
            $this->vue->message("Accès réservé aux commerçants.");
            return;
        }

        $ventes = $this->modele->getHistoriqueVentes($_SESSION['id']);

        $totalQuantite = 0;
        $totalMontant = 0.0;
        foreach ($ventes as $v) {
            $totalQuantite += (int) $v['quantite_vendue'];
            $totalMontant  += (int) $v['quantite_vendue'] * (float) $v['prix'];
        }

        $this->vue->historique($ventes, $totalQuantite, $totalMontant);
    }

    public function print_content() {
        return $this->vue->close_buffer();
    }


    public function liste() {

        if (($_SESSION['role'] ?? '') !== 'habitant'
            || empty($_SESSION['id'])) {

            $this->vue->message(
                'Connectez-vous avec un compte habitant.'
            );

            return;
        }

        $id = $_SESSION['id'];

        $reservations = $this->modele->parStatut($id, 'en_cours');

        $historique = $this->modele->parStatut($id, 'recuperee');

        $this->vue->liste($reservations, $historique);
    }
}
?>
