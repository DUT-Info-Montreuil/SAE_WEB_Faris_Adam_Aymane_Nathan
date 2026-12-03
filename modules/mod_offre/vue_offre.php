<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('./vue_generique.php');

class Vue_offre extends Vue_generique {
    public function __construct() {
        parent::__construct();
    }

    public function liste($offres, $motCle = '', $categories = [], $categorie = '') {
        echo '<h2 class="h3 mb-4">Paniers disponibles</h2>';
        echo '
            <form id="form-recherche-offres" method="get" action="index.php" class="mb-4">
                <input type="hidden" name="module" value="offre">
                <input type="hidden" name="action" value="liste">

                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-8">
                    <label for="recherche" class="form-label">Rechercher une offre</label>
                    <div class="input-group">
                       <input type="search" id="recherche" name="recherche"
                       class="form-control" value="' . e($motCle) . '">
                       <button type="submit" class="btn btn-success">Rechercher</button>
                    </div>
                </div>

        <div class="col-12 col-md-4">
            <label for="categorie" class="form-label">Catégorie</label>
            <select id="categorie" name="categorie" class="form-select">
                <option value="">Toutes les catégories</option>';

        foreach ($categories as $nomCategorie) {
            $selection = $nomCategorie === $categorie ? ' selected' : '';

            echo '<option value="' . e($nomCategorie) . '"' . $selection . '>'
                . e($nomCategorie) . '</option>';
        }

        echo '
            </select>
        </div>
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

        if ((int) $o['quantite_disponible'] <= 0) {
            echo '<p class="text-danger">Plus de panier disponible.</p>';
        } elseif (!isset($_SESSION['login'])) {
            echo '<p><a href="index.php?module=connexion&action=connexion">Connectez-vous</a> pour réserver ce panier.</p>';
        } elseif ($_SESSION['role'] === 'habitant') {
            echo '
            <form method="post" action="index.php?module=reservation&action=reserver">
                <input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">
                <input type="hidden" name="id_offre" value="' . (int) $o['id_offre'] . '">
                <button type="submit" class="btn btn-success">Réserver ce panier</button>
            </form>';
        }
    }

    public function message($texte) {
        echo '<div class="alert alert-danger">' . e($texte) . '</div>';
    }

    public function form_publier($v = []) {
        $val = function ($cle) use ($v) { return isset($v[$cle]) ? e($v[$cle]) : ''; };
        echo '
        <div class="row justify-content-center"><div class="col-md-8 col-lg-6">
        <h2 class="h3 mb-3">Publier une offre</h2>
        <form method="post" action="index.php?module=offre&action=publier">
            <input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">
            <div class="mb-3">
                <label class="form-label" for="nom_produit">Nom du panier</label>
                <input class="form-control" type="text" id="nom_produit" name="nom_produit" maxlength="100"
                       value="' . $val('nom_produit') . '" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" maxlength="500">' . $val('description') . '</textarea>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label" for="prix">Prix (€)</label>
                    <input class="form-control" type="number" id="prix" name="prix" min="0" step="0.01"
                           value="' . $val('prix') . '" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label" for="quantite">Quantité</label>
                    <input class="form-control" type="number" id="quantite" name="quantite" min="1" max="999"
                           value="' . $val('quantite') . '" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="debut">Début du retrait</label>
                    <input class="form-control" type="datetime-local" id="debut" name="debut"
                           value="' . $val('debut') . '" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="fin">Fin du retrait</label>
                    <input class="form-control" type="datetime-local" id="fin" name="fin"
                           value="' . $val('fin') . '" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Publier</button>
            <a class="btn btn-link" href="index.php?module=offre&action=liste">Annuler</a>
        </form>
        </div></div>';
    }

    // Message de succès / information
    public function succes($texte) {
        echo '<div class="alert alert-success">' . e($texte) . '</div>';
    }
}

?>
