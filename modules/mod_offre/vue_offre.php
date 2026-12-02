<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('./vue_generique.php');

class Vue_offre extends Vue_generique {
    public function __construct() {
        parent::__construct();
    }

    public function liste($offres, $motCle = '') {
        echo '<h2 class="h3 mb-4">Paniers disponibles</h2>';
        echo '
        <form id="form-recherche-offres" method="get" action="index.php" class="mb-4">
            <input type="hidden" name="module" value="offre">
            <input type="hidden" name="action" value="liste">

            <label for="recherche" class="form-label">Rechercher une offre</label>
            <div class="input-group">
                <input type="search" id="recherche" name="recherche"
                    class="form-control" value="' . e($motCle) . '">
            <button type="submit" class="btn btn-success">Rechercher</button>
            </div>
        </form>';

        echo '<p id="etat-recherche-offres" class="text-muted" role="status"></p>';
        echo '<div id="resultats-offres">';

        if (empty($offres)) {
            echo '<p class="text-muted">Aucun panier disponible pour le moment.</p>';
            echo '</div>';
            return;
        }
        echo '<div class="row g-3">';
        foreach ($offres as $o) {
            echo '
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card carte-offre h-100">
                    <div class="card-body">
                        <h3 class="h5 card-title">' . e($o['nom_produit']) . '</h3>
                        <p class="text-muted mb-1">' . e($o['nom_commerce']) . '</p>
                        <p class="prix mb-1">' . number_format($o['prix'], 2, ',', ' ') . ' €</p>
                        <p class="small mb-3">Retrait : ' . e($o['heure_debut_retrait']) . ' → ' . e($o['heure_limite_retrait']) . '<br>
                            Reste : ' . (int) $o['quantite_disponible'] . '</p>
                        <a class="btn btn-success btn-sm"
                           href="index.php?module=offre&action=detail&id=' . (int) $o['id_offre'] . '">Voir</a>
                    </div>
                </div>
            </div>';
        }
        echo '</div></div>';
    }

    public function detail($o) {
        echo '
        <a href="index.php?module=offre&action=liste" class="small">&larr; Retour aux offres</a>
        <h2 class="h3 mt-2">' . e($o['nom_produit']) . '</h2>
        <p class="text-muted">' . e($o['nom_commerce']) . ' – ' . e($o['adresse']) . '</p>
        <p>' . nl2br(e($o['description'])) . '</p>
        <p class="prix fs-4">' . number_format($o['prix'], 2, ',', ' ') . ' €</p>
        <p>Retrait : ' . e($o['heure_debut_retrait']) . ' → ' . e($o['heure_limite_retrait']) . '<br>
           Quantité restante : ' . (int) $o['quantite_disponible'] . '</p>';
    }

    public function message($texte) {
        echo '<div class="alert alert-danger">' . e($texte) . '</div>';
    }
}
?>
