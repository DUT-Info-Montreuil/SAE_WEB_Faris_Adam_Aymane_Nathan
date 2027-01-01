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
    <div class="page-mobile">
        <div class="cadre-mobile">
            <div class="contenu-mobile"
                 style="padding:24px 22px 18px">';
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

                <div class="row g-2">
    <div class="col-12">
        <div class="barre-recherche">

            <input type="search"
                   id="recherche"
                   name="recherche"
                   placeholder="Rechercher une offre..."
                   aria-label="Rechercher une offre"
                   value="' . e($motCle) . '">

            <button type="submit"
                    class="bouton-recherche"
                    aria-label="Rechercher">

                <svg width="20" height="20"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     aria-hidden="true">

                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="M16 16L21 21"></path>

                </svg>
            </button>
        </div>
    </div>

    <div class="col-12">
        <select id="categorie"
                name="categorie"
                class="form-select filtre-categorie"
                aria-label="Filtrer par catégorie">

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

        echo '<div id="carte-offres" role="region" aria-label="Carte des commerces"></div>';

        $donnees = json_encode($offres, JSON_INVALID_UTF8_SUBSTITUTE);

        echo '<div id="resultats-offres"
                   data-offres="' . e((string) $donnees) . '">';

        foreach ($offres as $o) {
            $epuise = (int) ($o['quantite_disponible'] ?? 0) <= 0;
            echo '<p>
                <a href="index.php?module=offre&action=detail&id='
                . (int) $o['id_offre'] . '">'
                . e($o['nom_produit']) .
                '</a>'
                . ($epuise ? ' <span class="badge stock-offre">Épuisé</span>' : '') .
                '</p>';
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
                  action="index.php?module=panier&action=ajouter"
                  id="form-ajout-panier">

                <input type="hidden"
                       name="csrf_token"
                       value="' . e((string) ($_SESSION['csrf_token'] ?? '')) . '">

                <input type="hidden"
                       name="id_offre"
                       id="panier-id-offre">

                <button type="submit"
                        id="btn-ajouter-panier"
                        class="btn btn-gachi w-100 py-3 mt-4 rounded-4 fw-bold">
                    Ajouter au panier
                </button>

            </form>

            <form method="post"
                  action="index.php?module=favori&action=ajouter"
                  id="form-ajout-favori">

                <input type="hidden"
                       name="csrf_token"
                       value="' . e((string) ($_SESSION['csrf_token'] ?? '')) . '">

                <input type="hidden"
                       name="id_commercant"
                       id="favori-id-commercant">

                <button type="submit"
                        class="btn btn-outline-gachi w-100 py-2 mt-2 rounded-4 fw-semibold">
                    Ajouter le commerce aux favoris
                </button>

            </form>';
        } elseif (!isset($_SESSION['login'])) {
            echo '
            <a href="index.php?module=connexion&action=connexion"
               class="btn btn-gachi w-100 py-3 mt-4 rounded-4">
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

        $debut = strtotime((string) $o['heure_debut_retrait']);
        $fin = strtotime((string) $o['heure_limite_retrait']);

        $date = date('d/m/Y', $debut);
        $heureDebut = date('H:i', $debut);
        $heureFin = date('H:i', $fin);

        if (date('Y-m-d', $debut) !== date('Y-m-d', $fin)) {
            $heureFin = date('d/m/Y H:i', $fin);
        }

        echo '
        <a href="index.php?module=offre&action=liste"
        class="text-gachi text-decoration-none mb-3">
        ← Retour aux offres
        </a>

            <h2 class="fw-bold mb-4">Détail de l’offre</h2>

            <h3 class="fw-bold">
        ' . e($o['nom_produit']) . '
            </h3>

        <div class="d-flex gap-2 mb-4">
            <span class="badge rounded-pill bg-gachi fs-6 px-3 py-2">
                ' . $prix . ' €
            </span>

            <span class="badge rounded-pill stock-offre fs-6 px-3 py-2">
                ' . ($quantite <= 0 ? 'Épuisé' : $quantite . ' en stock') . '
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
            echo '<p class="text-gachi mb-1">'
                . e($o['categorie']) . '</p>';
        }

        echo '
            <p class="text-muted mb-0">
                ' . e($o['adresse']) . '
            </p>
        </div>';

        $estProprietaire = (($_SESSION['role'] ?? '') === 'commercant')
            && isset($_SESSION['id'])
            && (int) $_SESSION['id'] === (int) ($o['id_commercant'] ?? 0);

        if ($estProprietaire) {
            echo '
        <a class="btn btn-outline-gachi"
           href="index.php?module=offre&action=modifier&id=' . (int) ($o['id_offre'] ?? 0) . '">
            Modifier cette offre
        </a>';
        } elseif ($quantite <= 0) {
            echo '<p class="stock-offre px-3 py-2 rounded-3">Offre épuisée.</p>';
        } elseif (!isset($_SESSION['login'])) {
            echo '
                <a href="index.php?module=connexion&action=connexion"
                    class="btn btn-gachi w-100 py-3 rounded-4">
                    Se connecter
                </a>';
        } elseif (($_SESSION['role'] ?? '') === 'habitant') {
            echo '
        <form method="post"
              action="index.php?module=reservation&action=reserver">

            <input type="hidden" name="csrf_token"
                   value="' . e((string) ($_SESSION['csrf_token'] ?? '')) . '">

            <input type="hidden" name="id_offre"
                   value="' . (int) $o['id_offre'] . '">

            <button type="submit"
                    class="btn btn-gachi w-100 py-3 rounded-4 fw-bold">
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
        echo '<a href="index.php?module=offre&action=liste">Retour aux offres</a>';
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
            <button type="submit" class="btn btn-gachi">Publier</button>
            <a class="btn btn-link" href="index.php?module=offre&action=mes_offres">Annuler</a>
        </form>
        </div></div>';

        echo $this->fermer_cadre_mobile();
    }

    /**
     * @param array<string, mixed> $v
     */
    public function form_modifier(array $v, string $erreur = ''): void
    {
        $val = static fn(string $cle): string => e((string) ($v[$cle] ?? ''));

        echo $this->ouvrir_cadre_mobile();

        echo '<h2 class="h3 mb-3">Modifier l\'offre</h2>';
        if ($erreur !== '') {
            echo '<div class="alert alert-danger">' . e($erreur) . '</div>';
        }
        echo '
        <form method="post" action="index.php?module=offre&action=modifier">
            <input type="hidden" name="csrf_token" value="' . e((string) ($_SESSION['csrf_token'] ?? '')) . '">
            <input type="hidden" name="id_offre" value="' . (int) ($v['id_offre'] ?? 0) . '">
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
                    <input class="form-control" type="number" id="quantite" name="quantite" min="0" max="999"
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
            <button type="submit" class="btn btn-gachi">Enregistrer</button>
            <a class="btn btn-link" href="index.php?module=offre&action=mes_offres">Annuler</a>
        </form>';

        echo $this->fermer_cadre_mobile();
    }

    /**
     * @param array<int, array<string, mixed>> $offres
     */
    public function mes_offres(array $offres): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '<h2 class="h3 mb-3">Mes offres</h2>';
        echo '<a class="btn btn-gachi mb-3" href="index.php?module=offre&action=publier">+ Publier une offre</a>';

        if (empty($offres)) {
            echo '<p class="text-muted">Vous n\'avez publié aucune offre.</p>';
            echo $this->fermer_cadre_mobile();
            return;
        }

        $csrf = e((string) ($_SESSION['csrf_token'] ?? ''));

        echo '<div style="display: flex; flex-direction: column; gap: 14px;">';
        foreach ($offres as $o) {
            $id = (int) ($o['id_offre'] ?? 0);
            echo '
            <div class="card carte-offre" style="width: 100%;">
                <div class="card-body">
                    <h3 class="h5 card-title">' . e((string) ($o['nom_produit'] ?? ''))
                . ((int) ($o['quantite_disponible'] ?? 0) <= 0 ? ' <span class="badge stock-offre">Épuisée</span>' : '')
                . '</h3>                    <p class="prix mb-1">' . number_format((float) ($o['prix'] ?? 0), 2, ',', ' ') . ' €</p>
                    <p class="small mb-3">Retrait : ' . e((string) ($o['heure_debut_retrait'] ?? '')) . ' → ' . e((string) ($o['heure_limite_retrait'] ?? '')) . '<br>
                        Reste : ' . (int) ($o['quantite_disponible'] ?? 0) . '</p>
                    <div style="display: flex; gap: 8px;">
                        <a class="btn btn-outline-gachi btn-sm"
                           href="index.php?module=offre&action=modifier&id=' . $id . '">Modifier</a>
                        <form method="post" action="index.php?module=offre&action=supprimer"
                              onsubmit="return confirm(\'Supprimer définitivement cette offre ?\');">
                            <input type="hidden" name="csrf_token" value="' . $csrf . '">
                            <input type="hidden" name="id_offre" value="' . $id . '">
                            <button type="submit" class="btn btn-supprimer btn-sm">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>';
        }
        echo '</div>';

        echo $this->fermer_cadre_mobile();
    }

    public function succes(string $texte): void
    {
        echo $this->ouvrir_cadre_mobile();
        echo '<div class="alert alert-success">' . e($texte) . '</div>';
        echo $this->fermer_cadre_mobile();
    }

    public function tableau_bord(string $nomCommerce, int $nbOffresActives): void
    {
        $lien = static function (string $href, string $libelle): string {
            return '
        <a href="' . $href . '"
           style="display:flex; justify-content:space-between; align-items:center; background:#fff; border-radius:16px; padding:18px 16px; margin-bottom:12px; color:#14301f; font-weight:600; text-decoration:none; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
            <span>' . $libelle . '</span>
            <span style="color:#6c757d;">&rsaquo;</span>
        </a>';
        };

        echo $this->ouvrir_cadre_mobile();

        echo '
    <h1 style="color:#14301f; font-size:1.7rem; font-weight:700; margin-bottom:16px;">Tableau de bord</h1>

    <div style="display:flex; align-items:center; justify-content:center; height:110px; border-radius:18px; margin-bottom:14px; background:linear-gradient(135deg, #d6e9d8, #fde5cc); color:#14301f; font-weight:500; text-align:center; padding:0 12px;">'
            . e($nomCommerce) . '</div>

    <div style="background:#fff; border-radius:16px; padding:16px; margin-bottom:14px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
        <div style="color:#5f6b63; font-size:0.9rem;">Offres actives</div>
        <div style="color:#2e7d4f; font-size:2rem; font-weight:700;">' . $nbOffresActives . '</div>
    </div>

    <a href="index.php?module=offre&action=mes_offres" class="btn btn-gachi w-100 py-3 mb-3">
        Voir les offres
    </a>'
            . $lien('index.php?module=reservation&action=valider_retrait', 'Gérer les réservations')
            . $lien('index.php?module=reservation&action=historique', 'Historique des ventes')
            . $lien('index.php?module=profil&action=voir', 'Profil commerce');

        echo $this->fermer_cadre_mobile();
    }

    private function bouton_favori(array $o, bool $estFavori): string
    {
        if (($_SESSION['role'] ?? '') !== 'habitant') {
            return '';
        }

        $csrf = e((string) ($_SESSION['csrf_token'] ?? ''));
        $action = $estFavori ? 'retirer' : 'ajouter';
        $classe = $estFavori ? 'btn-outline-danger-gachi' : 'btn-outline-gachi';
        $texte = $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris';

        return '
    <form method="post" action="index.php?module=favori&action=' . $action . '" class="mt-3">
        <input type="hidden" name="csrf_token" value="' . $csrf . '">
        <input type="hidden" name="id_commercant" value="' . (int) ($o['id_commercant'] ?? 0) . '">
        <input type="hidden" name="id_offre" value="' . (int) ($o['id_offre'] ?? 0) . '">
        <button type="submit" class="btn ' . $classe . ' w-100 py-2">' . $texte . '</button>
    </form>';
    }
}