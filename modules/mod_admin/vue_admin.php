<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../vue_generique.php';
require_once __DIR__ . '/../../composants/menu_nav/comp_menu_nav.php';

class Vue_admin extends Vue_generique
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

    private function jeton(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e((string) ($_SESSION['csrf_token'] ?? '')) . '">';
    }

    /**
     * @param array<int, array<string, mixed>> $attente
     * @param array<int, array<string, mixed>> $decisions
     * @param array{0: string, 1: string}|null $message
     */
    public function commerces(array $attente, array $decisions, ?array $message = null): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="d-flex justify-content-between align-items-start mb-3">
            <h2 class="h3 fw-bold mb-0">Commerces à valider</h2>
            <form method="post" action="index.php?module=connexion&action=deconnexion" class="m-0">
                ' . $this->jeton() . '
                <button type="submit" class="btn btn-outline-gachi btn-sm rounded-3">Déconnexion</button>
            </form>
        </div>';

        if ($message !== null) {
            $classe = ($message[0] === 'success') ? 'alert-success' : 'alert-warning';
            echo '<div class="alert ' . $classe . ' py-2 px-3 small" role="status">' . e($message[1]) . '</div>';
        }

        if (empty($attente)) {
            echo '<p class="text-muted">Aucun commerce en attente de validation.</p>';
        }

        foreach ($attente as $c) {
            echo '
            <div class="bloc-detail">
                <h3 class="h5 fw-bold mb-1">' . e((string) $c['nom_commerce']) . '</h3>
                <p class="text-muted small mb-1">' . e((string) $c['adresse']) . '</p>
                <p class="small mb-1">' . e((string) $c['email']) . '</p>';

            if (!empty($c['horaires_habituels'])) {
                echo '<p class="small mb-1">Horaires : ' . e((string) $c['horaires_habituels']) . '</p>';
            }
            if (!empty($c['description'])) {
                echo '<p class="small mb-1">' . e((string) $c['description']) . '</p>';
            }

            echo '
                <form method="post" action="index.php?module=admin&action=decider" class="d-flex gap-2 mt-3 mb-0">
                    ' . $this->jeton() . '
                    <input type="hidden" name="id_commercant" value="' . (int) $c['id_commercant'] . '">
                    <button type="submit" name="decision" value="valide" class="btn btn-gachi btn-sm flex-grow-1 rounded-3">Accepter</button>
                    <button type="submit" name="decision" value="refuse" class="btn btn-outline-gachi btn-sm flex-grow-1 rounded-3">Refuser</button>
                </form>
            </div>';
        }

        if (!empty($decisions)) {
            echo '<h3 class="h6 fw-bold mt-3">Dernières décisions</h3>';
            echo '<ul class="list-unstyled small">';
            foreach ($decisions as $d) {
                $texte = ($d['statut_validation'] === 'valide') ? 'accepté' : 'refusé';
                echo '<li>' . e((string) $d['nom_commerce']) . ' : ' . $texte . '</li>';
            }
            echo '</ul>';
        }

        echo $this->fermer_cadre_mobile();
    }

    public function acces_refuse(string $texte, bool $lienConnexion): void
    {
        echo $this->ouvrir_cadre_mobile();
        echo '<div class="alert alert-danger">' . e($texte) . '</div>';

        if ($lienConnexion) {
            echo '<a href="index.php?module=connexion&action=connexion&profil=admin" class="btn btn-gachi rounded-4">Connexion administrateur</a>';
        }

        echo $this->fermer_cadre_mobile();
    }
}
