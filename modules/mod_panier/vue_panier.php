<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once __DIR__ . '/../../vue_generique.php';
require_once __DIR__ . '/../../composants/menu_nav/comp_menu_nav.php';

class Vue_panier extends Vue_generique {
    private function debut() {
        echo '<div class="page-mobile">
        <div class="cadre-mobile">
            <div class="contenu-mobile p-3">
                <h2 class="fw-bold mb-4">Mon panier</h2>';
    }
    private function fin() {
        $menu = new Comp_menu_nav();

        echo '<a class="btn btn-outline-gachi w-100 my-3"
             href="index.php?module=offre&amp;action=liste">
             Continuer mes achats
          </a>
          </div>'
            . $menu->affiche() .
            '</div>
          </div>';
    }

    public function erreur($texte) {
        $this->debut();
        echo '<p role="alert">' . e($texte) . '</p>';
        if (!isset($_SESSION['login'])) {
            echo '<a href="index.php?module=connexion&amp;action=connexion">Se connecter</a>';
        }
        $this->fin();
    }

    public function liste($lignes, $total, $message) {
        $this->debut();
        if ($message !== '') {
            echo '<p class="alert alert-info">' . e($message) . '</p>';
        }
        if (!$lignes) {
            echo '<p class="my-auto text-center fw-bold text-gachi">
            Votre panier est vide
          </p>';

            $this->fin();
            return;
        }

        foreach ($lignes as $o) {
            $debut = strtotime($o['heure_debut_retrait']);
            $fin = strtotime($o['heure_limite_retrait']);
            $formatFin = date('Y-m-d', $debut) === date('Y-m-d', $fin) ? 'H:i' : 'd/m/Y H:i';
            $limite = $o['quantite'] >= $o['quantite_disponible'] ? 'disabled' : '';

            echo '<article class="bg-white rounded-4 shadow-sm p-3 mb-3 text-break">
                <h3 class="h5 fw-bold">' . e($o['nom_produit']) . '</h3>
                <p class="text-muted mb-2">' . e($o['nom_commerce']) . '</p>
                <p class="small">Retrait le ' . date('d/m/Y à H:i', $debut) . ' – ' . date($formatFin, $fin) . '</p>
                <details class="mb-3">
                    <summary class="text-gachi">Voir les détails</summary>
                    <p class="mt-2">' . nl2br(e($o['description'] ?? '')) . '</p>
                    <p>' . e($o['adresse']) . '</p>
                </details>
                <div class="d-flex justify-content-between mb-3">
                    <span>' . number_format($o['prix'], 2, ',', ' ') . ' € l’unité</span>
                    <strong class="text-gachi">' . number_format($o['sous_total'] / 100, 2, ',', ' ') . ' €</strong>
                </div>
                <form method="post" class="d-flex align-items-center gap-2 flex-wrap">
                    <input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">
                    <input type="hidden" name="id_offre" value="' . (int) $o['id_offre'] . '">
                    <button class="btn btn-outline-gachi" aria-label="Diminuer la quantité"
                        formaction="index.php?module=panier&amp;action=diminuer">−</button>
                    <strong>' . (int) $o['quantite'] . '</strong>
                    <button class="btn btn-outline-gachi" aria-label="Augmenter la quantité"
                        formaction="index.php?module=panier&amp;action=ajouter" ' . $limite . '>+</button>
                    <button class="btn btn-link text-danger ms-auto"
                        formaction="index.php?module=panier&amp;action=retirer">Retirer</button>
                </form>
            </article>';
        }
        echo '<div class="mt-auto d-flex justify-content-between fs-5 fw-bold px-2">
                <span>Total</span><span class="text-gachi">' . number_format($total / 100, 2, ',', ' ') . ' €</span>
              </div>';
        if ($lignes) {
            echo '<form method="post" action="index.php?module=panier&amp;action=acheter">
                <input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">
                <button class="btn btn-gachi w-100 mt-3">Acheter</button>
            </form>';
        }
        $this->fin();
    }

    public function paiement($contenu, $reference) {
        $this->debut();
        $total = number_format($contenu['total'] / 100, 2, ',', ' ');
        echo '<h3 class="h5 fw-bold">Paiement effectuer</h3>
            <p class="small">Vérifie tes articles avant de confirmer.</p>';
        foreach ($contenu['lignes'] as $o) {
            echo '<article class="bg-white rounded-4 p-3 mb-2">
                <strong>' . e($o['nom_produit']) . '</strong>
                <div>' . e($o['nom_commerce']) . '</div>
                <div class="small">Retrait du ' . date('d/m/Y à H:i', strtotime($o['heure_debut_retrait'])) .
                ' au ' . date('d/m/Y à H:i', strtotime($o['heure_limite_retrait'])) . '</div>
                <div class="text-gachi fw-bold">' . (int) $o['quantite'] . ' × ' .
                number_format($o['prix'], 2, ',', ' ') . ' € = ' .
                number_format($o['sous_total'] / 100, 2, ',', ' ') . ' €</div></article>';
        }
        echo '<form method="post" action="index.php?module=panier&amp;action=payer">
            <input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">
            <input type="hidden" name="reference" value="' . e($reference) . '">
            <button class="btn btn-gachi w-100 mt-3">Payer ' . $total . ' €</button>
            <button class="btn btn-outline-gachi w-100 mt-2"
                formaction="index.php?module=panier&amp;action=annuler">Annuler</button>
        </form>';
        $this->fin();
    }
}
