<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../vue_generique.php';
require_once __DIR__ . '/../../composants/menu_nav/comp_menu_nav.php';

class Vue_offre extends Vue_generique
{
    public function __construct()
    {
        parent::__construct();
    }

    private function ouvrir_cadre_mobile(): string
    {
        return '
        <div style="width: 100%; padding-top: 16px; padding-bottom: 16px; padding-left: 16px; padding-right: 16px; display: flex; justify-content: center; align-items: center; min-height: 100dvh; background-color: #e6e7e6;">
            <div style="width: 100%; max-width: 390px; min-height: 84dvh; border-radius: 22px; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; background-color: #eef3ec;">
                <div style="padding-top: 24px; padding-bottom: 18px; padding-left: 22px; padding-right: 22px; display: flex; flex-direction: column; flex-grow: 1;">';
    }

    private function fermer_cadre_mobile(): string
    {
        $menu = new Comp_menu_nav();

        return '
                </div>
                ' . $menu->affiche() . '
            </div>
        </div>';
    }

    /**
     * @param array<int, array<string, mixed>> $offres
     */
    public function liste(array $offres, string $motCle = '', array $categories = [], string $categorie = ''): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '<h2 class="h3 fw-bold mb-4">Offres disponibles</h2>';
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

        $donnees = json_encode($offres, JSON_INVALID_UTF8_SUBSTITUTE);

        echo '<div id="resultats-offres"
                   data-offres="' . e($donnees) . '">';

        foreach ($offres as $o) {
            echo '<p>
                <a href="index.php?module=offre&action=detail&id='
                . (int) $o['id_offre'] . '">'
                . e($o['nom_produit']) .
                '</a>
            </p>';
        }

        echo '</div>';

        echo '
        <dialog id="fiche-offre" aria-labelledby="fiche-nom">

            <button type="button" id="fermer-fiche"
                    aria-label="Fermer la fiche">
                ×
            </button>

            <p id="fiche-categorie"></p>

            <h2 id="fiche-nom"></h2>

            <span class="tarif-offre" id="fiche-prix"></span>

            <span id="fiche-stock"></span>

            <section>
                <h3>Description</h3>

                <p id="fiche-description"></p>

                <h3>Retrait</h3>

                <p id="fiche-retrait"></p>
            </section>

            <section>
                <h3 id="fiche-commerce"></h3>

                <p id="fiche-adresse"></p>
            </section>

               ';

                if (isset($_SESSION['login'])
                    && ($_SESSION['role'] ?? '') === 'habitant') {

                    echo '
                    <form method="post"
                          action="index.php?module=panier&action=ajouter">
        
                        <input type="hidden"
                               name="csrf_token"
                               value="' . e($_SESSION['csrf_token']) . '">
        
                        <input type="hidden"
                               name="id_offre"
                               id="panier-id-offre">
        
                        <button type="submit"
                                class="btn btn-success w-100 py-3 mt-4 rounded-4 fw-bold">
                            Ajouter au panier
                        </button>
        
                    </form>';

        } elseif (!isset($_SESSION['login'])) {

            echo '
            <a href="index.php?module=connexion&action=connexion"
               class="btn btn-success w-100 py-3 mt-4 rounded-4">
                Se connecter pour ajouter au panier
            </a>';
        }

        echo '</dialog>';

        echo $this->fermer_cadre_mobile();
    }

    /**
     * @param array<string, mixed> $o
     */
    public function detail(array $o): void
    {
        echo $this->ouvrir_cadre_mobile();

        $prix = number_format((float) $o['prix'], 2, ',', ' ');
        $quantite = (int) $o['quantite_disponible'];

        $debut = strtotime($o['heure_debut_retrait']);
        $fin = strtotime($o['heure_limite_retrait']);

        $date = date('d/m/Y', $debut);
        $heureDebut = date('H:i', $debut);
        $heureFin = date('H:i', $fin);

        if (date('Y-m-d', $debut) !== date('Y-m-d', $fin)) {
            $heureFin = date('d/m/Y H:i', $fin);
        }

        echo '
        <a href="index.php?module=offre&action=liste"
        class="text-success text-decoration-none mb-3">
        ← Retour aux offres
        </a>

            <h2 class="fw-bold mb-4">Détail de l’offre</h2>

            <h3 class="fw-bold">
        ' . e($o['nom_produit']) . '
            </h3>

        <div class="d-flex gap-2 mb-4">
            <span class="badge rounded-pill bg-success fs-6 px-3 py-2">
                ' . $prix . ' €
            </span>

            <span class="badge rounded-pill stock-offre fs-6 px-3 py-2">
                ' . $quantite . ' en stock
            </span>
        </div>

        <div class="bloc-detail">
            <h4 class="h5 fw-bold">Description</h4>

            <p class="text-muted">
                ' . nl2br(e($o['description'] ?? '')) . '
            </p>

            <h4 class="h5 fw-bold">Retrait</h4>

            <p class="text-muted mb-0">
                Le ' . $date . '<br>
                De ' . $heureDebut . ' à ' . $heureFin . '
            </p>
        </div>
    
        <div class="bloc-detail">
            <h4 class="h5 fw-bold">
                ' . e($o['nom_commerce']) . '
            </h4>';

        if (!empty($o['categorie'])) {
            echo '<p class="text-success mb-1">'
                . e($o['categorie']) . '</p>';
        }

        echo '
            <p class="text-muted mb-0">
                ' . e($o['adresse']) . '
            </p>
        </div>';

        if ($quantite <= 0) {
            echo '<p class="text-danger">Offre épuisée.</p>';

        } elseif (!isset($_SESSION['login'])) {
            echo '
                <a href="index.php?module=connexion&action=connexion"
                    class="btn btn-success w-100 py-3 rounded-4">
                    Se connecter
                </a>';

        } elseif (($_SESSION['role'] ?? '') === 'habitant') {
            echo '
        <form method="post"
              action="index.php?module=reservation&action=reserver">

            <input type="hidden" name="csrf_token"
                   value="' . e($_SESSION['csrf_token'] ?? '') . '">

            <input type="hidden" name="id_offre"
                   value="' . (int) $o['id_offre'] . '">

            <button type="submit"
                    class="btn btn-success w-100 py-3 rounded-4 fw-bold">
                Réserver ce panier
            </button>
        </form>';
        }

        echo $this->fermer_cadre_mobile();
    }

    public function message(string $texte): void
    {
        echo $this->ouvrir_cadre_mobile();
        echo '<div class="alert alert-danger">' . e($texte) . '</div>';
        echo $this->fermer_cadre_mobile();
    }

    /**
     * @param array<string, mixed> $v
     */
    public function form_publier(array $v = []): void
    {
        $val = static fn(string $cle): string => e((string) ($v[$cle] ?? ''));

        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="row justify-content-center"><div class="col-12">
        <h2 class="h3 mb-3">Publier une offre</h2>
        <form method="post" action="index.php?module=offre&action=publier">
            <input type="hidden" name="csrf_token" value="' . e((string) ($_SESSION['csrf_token'] ?? '')) . '">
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
                <div class="col-12 mb-3">
                    <label class="form-label" for="debut">Début du retrait</label>
                    <input class="form-control" type="datetime-local" id="debut" name="debut"
                           value="' . $val('debut') . '" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label" for="fin">Fin du retrait</label>
                    <input class="form-control" type="datetime-local" id="fin" name="fin"
                           value="' . $val('fin') . '" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Publier</button>
            <a class="btn btn-link" href="index.php?module=offre&action=liste">Annuler</a>
        </form>
        </div></div>';

        echo $this->fermer_cadre_mobile();
    }

    public function succes(string $texte): void
    {
        echo $this->ouvrir_cadre_mobile();
        echo '<div class="alert alert-success">' . e($texte) . '</div>';
        echo $this->fermer_cadre_mobile();
    }
}