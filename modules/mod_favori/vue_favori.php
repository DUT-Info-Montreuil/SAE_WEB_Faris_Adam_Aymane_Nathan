<?php

declare(strict_types=1);

namespace mod_favori;
use Comp_menu_nav;
use Vue_generique;

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../vue_generique.php';
require_once __DIR__ . '/../../composants/menu_nav/comp_menu_nav.php';

class Vue_favori extends Vue_generique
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

    public function message(string $texte): void
    {
        echo $this->ouvrir_cadre_mobile();
        echo '<div class="alert alert-danger">' . e($texte) . '</div>';
        echo '<a href="index.php?module=offre&action=liste">Retour aux offres</a>';
        echo $this->fermer_cadre_mobile();
    }

    /**
     * @param array<int, array<string, mixed>> $favoris
     */
    public function liste(array $favoris): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '<h1 style="color:#14301f; font-size:1.7rem; font-weight:700; margin-bottom:16px;">Favoris</h1>';
        echo '<h2 style="color:#14301f; font-size:1.05rem; font-weight:600; margin-bottom:12px;">Mes commerces favoris</h2>';

        if (empty($favoris)) {
            echo '<p style="color:#5f6b63;">Vous n\'avez aucun commerce favori.</p>';
            echo '<a href="index.php?module=offre&action=liste" class="btn btn-gachi w-100 py-2">Voir les paniers disponibles</a>';
            echo $this->fermer_cadre_mobile();
            return;
        }

        $csrf = e((string)($_SESSION['csrf_token'] ?? ''));

        echo '<div style="display:flex; flex-direction:column; gap:14px;">';
        foreach ($favoris as $f) {
            $id = (int)($f['id_commercant'] ?? 0);
            $nom = (string)($f['nom_commerce'] ?? '');
            $initiale = strtoupper(substr($nom, 0, 1));

            echo '
            <div style="background:#fff; border-radius:16px; padding:16px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
                    <div style="width:48px; height:48px; border-radius:12px; background:#fde5cc; color:#8a4b0f; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1.2rem; flex-shrink:0;">'
                . e($initiale) . '</div>
                    <div>
                        <div style="color:#14301f; font-weight:700;">' . e($nom) . '</div>
                        <div style="color:#5f6b63; font-size:0.875rem;">Commerce favori</div>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <a href="index.php?module=favori&action=offres&id=' . $id . '" class="btn btn-gachi py-2">Voir les offres</a>
                    <form method="post" action="index.php?module=favori&action=retirer"
                          onsubmit="return confirm(\'Retirer ce commerce de vos favoris ?\');">
                        <input type="hidden" name="csrf_token" value="' . $csrf . '">
                        <input type="hidden" name="id_commercant" value="' . $id . '">
                        <button type="submit" class="btn btn-outline-danger-gachi w-100 py-2">Retirer des favoris</button>
                    </form>
                </div>
            </div>';
        }
        echo '</div>';

        echo $this->fermer_cadre_mobile();
    }

    /**
     * @param array<string, mixed> $commerce
     * @param array<int, array<string, mixed>> $offres
     */
    public function offres(array $commerce, array $offres): void
    {
        echo $this->ouvrir_cadre_mobile();

        // Bouton de retour aux favoris
        echo '<a href="index.php?module=favori&action=liste"
             class="btn btn-outline-gachi btn-sm rounded-4 px-3 mb-3 align-self-start fw-semibold">
              ← Mes favoris
          </a>';

        echo '<h1 style="color:#14301f; font-size:1.5rem; font-weight:700; margin-bottom:16px;">'
            . e((string) ($commerce['nom_commerce'] ?? '')) . '</h1>';

        if (empty($offres)) {
            echo '<p style="color:#5f6b63;">Ce commerce n\'a aucune offre pour le moment.</p>';
            echo $this->fermer_cadre_mobile();
            return;
        }

        echo '<div style="display:flex; flex-direction:column; gap:14px;">';
        foreach ($offres as $o) {
            $epuisee = ((int) ($o['quantite_disponible'] ?? 0) <= 0);

            echo '
        <div style="background:#fff; border-radius:16px; padding:16px; box-shadow:0 2px 6px rgba(0,0,0,0.06);' . ($epuisee ? ' opacity:0.75;' : '') . '">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:6px;">
                <strong style="color:#14301f;">' . e((string) ($o['nom_produit'] ?? '')) . '</strong>'
                . ($epuisee ? '<span style="white-space:nowrap; background:#fde5cc; color:#8a4b0f; padding:4px 12px; border-radius:20px; font-weight:600; font-size:0.8rem;">Épuisé</span>' : '') . '
            </div>
            <div style="color:#2e7d4f; font-weight:700; margin-bottom:4px;">' . number_format((float) ($o['prix'] ?? 0), 2, ',', ' ') . ' €</div>
            <div style="color:#5f6b63; font-size:0.875rem; margin-bottom:12px;">'
                . ($epuisee ? 'Plus de stock' : 'Reste : ' . (int) ($o['quantite_disponible'] ?? 0)) . '</div>
            <a href="index.php?module=offre&action=detail&id=' . (int) ($o['id_offre'] ?? 0) . '"
               class="btn ' . ($epuisee ? 'btn-outline-gachi' : 'btn-gachi') . ' w-100 py-2">Voir</a>
        </div>';
        }
        echo '</div>';

        echo $this->fermer_cadre_mobile();
    }
}