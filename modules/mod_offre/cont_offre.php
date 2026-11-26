<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('vue_offre.php');
require_once('modele_offre.php');

class Cont_offre {
    private $vue;
    private $modele;

    public function __construct() {
        $this->vue = new Vue_offre();
        $this->modele = new Modele_offre();
    }

    public function liste() {
        $motCle = filter_input(INPUT_GET, 'recherche');
        $motCle = is_string($motCle) ? trim($motCle) : '';

        $offres = $this->modele->getOffresDisponibles($motCle);
        $this->vue->liste($offres, $motCle);
    }

    public function detail() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null) {
            http_response_code(400);
            $this->vue->message("Identifiant invalide.");
            return;
        }

        $offre = $this->modele->getOffreById($id);
        if (!$offre) {
            http_response_code(404);
            $this->vue->message("Offre introuvable.");
            return;
        }
        $this->vue->detail($offre);
    }

    public function print_content() {
        return $this->vue->close_buffer();
    }
}
?>
