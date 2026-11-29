<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('./vue_generique.php');

class Vue_reservation extends Vue_Generique {
    public function __construct() {
        parent::__construct();
    }

    public function confirmation($r) {
        echo '
        <div class="alert alert-success">Votre panier est réservé !</div>
        <p>' . e($r['nom_produit']) . ' – ' . e($r['nom_commerce']) . ', ' . e($r['adresse']) . '<br>
           Pensez à passer le récupérer entre ' . e($r['heure_debut_retrait']) . ' et ' . e($r['heure_limite_retrait']) . '.</p>
        <a href="index.php?module=offre&action=liste">Retour aux offres</a>';
    }

    public function message($texte) {
        echo '<div class="alert alert-danger">' . e($texte) . '</div>';
        echo '<a href="index.php?module=offre&action=liste">Retour aux offres</a>';
    }
}
?>
