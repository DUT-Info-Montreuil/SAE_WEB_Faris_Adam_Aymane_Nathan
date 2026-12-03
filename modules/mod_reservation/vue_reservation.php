<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../vue_generique.php';
require_once __DIR__ . '/../../composants/menu_nav/comp_menu_nav.php';

class Vue_reservation extends Vue_Generique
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
     * @param array<string, mixed> $r
     */
    public function confirmation(array $r): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="alert alert-success">Votre panier est réservé !</div>
        <p>' . e((string) ($r['nom_produit'] ?? '')) . ' – ' . e((string) ($r['nom_commerce'] ?? '')) . ', ' . e((string) ($r['adresse'] ?? '')) . '<br>
           Pensez à passer le récupérer entre ' . e((string) ($r['heure_debut_retrait'] ?? '')) . ' et ' . e((string) ($r['heure_limite_retrait'] ?? '')) . '.</p>
        <a href="index.php?module=offre&action=liste">Retour aux offres</a>';

        echo $this->fermer_cadre_mobile();
    }

    public function message(string $texte): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '<div class="alert alert-danger">' . e($texte) . '</div>';
        echo '<a href="index.php?module=offre&action=liste">Retour aux offres</a>';

        echo $this->fermer_cadre_mobile();
    }
}