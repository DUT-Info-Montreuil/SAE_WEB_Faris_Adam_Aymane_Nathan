<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once __DIR__ . '/cont_panier.php';

class Mod_panier {
    private $controleur;

    public function __construct() {
        $this->controleur = new Cont_panier();
    }

    public function exec() {
        $action = $_GET['action'] ?? 'liste';
        if ($action === 'liste') {
            $this->controleur->liste();
        } elseif (in_array($action, ['ajouter', 'diminuer', 'retirer', 'acheter', 'payer', 'annuler'], true)) {
            $this->controleur->modifier($action);
        } else {
            http_response_code(404);
            $this->controleur->erreur('Action inconnue.');
        }
    }

    public function print_content() {
        return $this->controleur->print_content();
    }
}
