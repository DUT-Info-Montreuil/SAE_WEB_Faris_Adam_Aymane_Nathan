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
    public function liste(array $offres, string $motCle = ''): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '<h2 class="h3 mb-4">Paniers disponibles</h2>';
        echo '
        <form method="get" action="index.php" class="mb-4">
            <input type="hidden" name="module" value="offre">
            <input type="hidden" name="action" value="liste">

            <label for="recherche" class="form-label">Rechercher une offre</label>
            <div class="input-group">
                <input type="search" id="recherche" name="recherche"
                    class="form-control" value="' . e($motCle) . '">
            <button type="submit" class="btn btn-success">Rechercher</button>
            </div>
        </form>';

        if (empty($offres)) {
            echo '<p class="text-muted">Aucun panier disponible pour le moment.</p>';
            echo $this->fermer_cadre_mobile();
            return;
        }

        echo '<div style="display: flex; flex-direction: column; gap: 14px;">';
        foreach ($offres as $o) {
            echo '
            <div class="card carte-offre" style="width: 100%;">
                <div class="card-body">
                    <h3 class="h5 card-title">' . e((string) ($o['nom_produit'] ?? '')) . '</h3>
                    <p class="text-muted mb-1">' . e((string) ($o['nom_commerce'] ?? '')) . '</p>
                    <p class="prix mb-1">' . number_format((float) ($o['prix'] ?? 0), 2, ',', ' ') . ' €</p>
                    <p class="small mb-3">Retrait : ' . e((string) ($o['heure_debut_retrait'] ?? '')) . ' → ' . e((string) ($o['heure_limite_retrait'] ?? '')) . '<br>
                        Reste : ' . (int) ($o['quantite_disponible'] ?? 0) . '</p>
                    <a class="btn btn-success btn-sm"
                       href="index.php?module=offre&action=detail&id=' . (int) ($o['id_offre'] ?? 0) . '">Voir</a>
                </div>
            </div>';
        }
        echo '</div>';

        echo $this->fermer_cadre_mobile();
    }

    /**
     * @param array<string, mixed> $o
     */
    public function detail(array $o): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <a href="index.php?module=offre&action=liste" class="small">← Retour aux offres</a>
        <h2 class="h3 mt-2">' . e((string) ($o['nom_produit'] ?? '')) . '</h2>
        <p class="text-muted">' . e((string) ($o['nom_commerce'] ?? '')) . ' – ' . e((string) ($o['adresse'] ?? '')) . '</p>
        <p>' . nl2br(e((string) ($o['description'] ?? ''))) . '</p>
        <p class="prix fs-4">' . number_format((float) ($o['prix'] ?? 0), 2, ',', ' ') . ' €</p>
        <p>Retrait : ' . e((string) ($o['heure_debut_retrait'] ?? '')) . ' → ' . e((string) ($o['heure_limite_retrait'] ?? '')) . '<br>
           Quantité restante : ' . (int) ($o['quantite_disponible'] ?? 0) . '</p>';

        $estProprietaire = (($_SESSION['role'] ?? '') === 'commercant')
            && isset($_SESSION['id'])
            && (int) $_SESSION['id'] === (int) ($o['id_commercant'] ?? 0);

        if ($estProprietaire) {
            echo '
            <a class="btn btn-outline-success"
               href="index.php?module=offre&action=modifier&id=' . (int) ($o['id_offre'] ?? 0) . '">Modifier cette offre</a>';
        } elseif ((int) ($o['quantite_disponible'] ?? 0) <= 0) {
            echo '<p class="text-danger">Plus de panier disponible.</p>';
        } elseif (!isset($_SESSION['login'])) {
            echo '<p><a href="index.php?module=connexion&action=connexion">Connectez-vous</a> pour réserver ce panier.</p>';
        } elseif (($_SESSION['role'] ?? '') === 'habitant') {
            echo '
            <form method="post" action="index.php?module=reservation&action=reserver">
                <input type="hidden" name="csrf_token" value="' . e((string) ($_SESSION['csrf_token'] ?? '')) . '">
                <input type="hidden" name="id_offre" value="' . (int) ($o['id_offre'] ?? 0) . '">
                <button type="submit" class="btn btn-success">Réserver ce panier</button>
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
            <button type="submit" class="btn btn-success">Publier</button>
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
            <button type="submit" class="btn btn-success">Enregistrer</button>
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
        echo '<a class="btn btn-success mb-3" href="index.php?module=offre&action=publier">+ Publier une offre</a>';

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
                    . ((int) ($o['quantite_disponible'] ?? 0) <= 0 ? ' <span class="badge bg-secondary">Épuisée</span>' : '')
                    . '</h3>                    <p class="prix mb-1">' . number_format((float) ($o['prix'] ?? 0), 2, ',', ' ') . ' €</p>
                    <p class="small mb-3">Retrait : ' . e((string) ($o['heure_debut_retrait'] ?? '')) . ' → ' . e((string) ($o['heure_limite_retrait'] ?? '')) . '<br>
                        Reste : ' . (int) ($o['quantite_disponible'] ?? 0) . '</p>
                    <div style="display: flex; gap: 8px;">
                        <a class="btn btn-outline-success btn-sm"
                           href="index.php?module=offre&action=modifier&id=' . $id . '">Modifier</a>
                        <form method="post" action="index.php?module=offre&action=supprimer"
                              onsubmit="return confirm(\'Supprimer définitivement cette offre ?\');">
                            <input type="hidden" name="csrf_token" value="' . $csrf . '">
                            <input type="hidden" name="id_offre" value="' . $id . '">
                            <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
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

    public function acceuil(string $nomCommerce, int $nbOffresActives): void
    {
        $lien = static function (string $href, string $libelle): string {
            return '
        <a href="' . $href . '"
           style="display:flex; justify-content:space-between; align-items:center; background:#ffffff; border-radius:18px; padding:18px 20px; margin-bottom:14px; color:#1b241d; font-size:1.05rem; font-weight:500; text-decoration:none; box-shadow:0 4px 12px rgba(20,48,31,0.05);">
            <span>' . $libelle . '</span>
            <span style="color:#3d4840; font-size:1.25rem; line-height:1;">&rsaquo;</span>
        </a>';
        };

        echo $this->ouvrir_cadre_mobile();

        echo '
    <div style="color:#2d7a46; font-size:0.75rem; font-weight:700; letter-spacing:0.8px; text-transform:uppercase; margin-bottom:2px;">ÉCRAN 09</div>
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
        <h1 style="color:#161d18; font-size:1.75rem; font-weight:700; margin:0; line-height:1.15;">Tableau de bord</h1>
        <span style="display:inline-block; width:26px; height:26px; border-radius:50%; background-color:#d8ded8; flex-shrink:0;"></span>
    </div>

    <div style="display:flex; align-items:center; justify-content:center; height:124px; border-radius:20px; margin-bottom:16px; padding:0 16px; text-align:center; background:linear-gradient(115deg, #d7ead8 0%, #e7e8ce 48%, #f8dec0 100%); color:#1d4e2e; font-size:1rem; font-weight:500; box-shadow:0 3px 10px rgba(20,48,31,0.04);">'
            . e($nomCommerce) . '</div>

    <div style="background:#ffffff; border-radius:20px; padding:18px 20px; margin-bottom:16px; box-shadow:0 4px 12px rgba(20,48,31,0.05);">
        <div style="color:#6c757d; font-size:0.95rem; font-weight:400; margin-bottom:4px;">Offres actives</div>
        <div style="color:#2b7a44; font-size:2rem; font-weight:700; line-height:1.1;">' . $nbOffresActives . '</div>
    </div>

    <a href="index.php?module=offre&action=mes_offres"
       style="display:block; text-align:center; padding:16px 20px; border-radius:16px; background:#2e7d47; color:#ffffff; font-size:1.05rem; font-weight:600; text-decoration:none; margin-bottom:16px; box-shadow:0 4px 12px rgba(46,125,71,0.18);">
        Voir les offres
    </a>'
            . $lien('index.php?module=reservation&action=valider_retrait', 'Gérer les réservations')
            . $lien('index.php?module=reservation&action=historique', 'Historique des ventes')
            . $lien('index.php?module=profil&action=voir', 'Profil commerce');

        echo $this->fermer_cadre_mobile();
    }
}