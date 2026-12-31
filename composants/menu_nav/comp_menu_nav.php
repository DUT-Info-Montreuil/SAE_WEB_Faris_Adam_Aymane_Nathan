<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

class Comp_menu_nav
{
    public function affiche(): string
    {
        $module = (string) ($_GET['module'] ?? 'offre');
        if ($module === 'accueil') {
            $module = 'offre';
        }

        $action = (string) ($_GET['action'] ?? '');
        $role = (string) ($_SESSION['role'] ?? 'habitant');

        if ($role === 'commercant') {
            $items = [
                ['href' => 'index.php?module=offre&action=tableau_bord',          'label' => 'Accueil',  'icon' => 'accueil',    'active' => ($module === 'offre' && !in_array($action, ['publier', 'mes_offres', 'modifier', 'supprimer'], true))],
                ['href' => 'index.php?module=offre&action=mes_offres',            'label' => 'Offres',   'icon' => 'sac',        'active' => ($module === 'offre' && in_array($action, ['publier', 'mes_offres', 'modifier', 'supprimer'], true))],
                ['href' => 'index.php?module=reservation&action=valider_retrait', 'label' => 'Réserv.',  'icon' => 'calendrier', 'active' => ($module === 'reservation' && $action !== 'historique')],
                ['href' => 'index.php?module=reservation&action=historique',      'label' => 'Ventes',   'icon' => 'graphique',  'active' => ($module === 'reservation' && $action === 'historique')],
                ['href' => 'index.php?module=profil&action=voir',                 'label' => 'Profil',   'icon' => 'utilisateur','active' => ($module === 'profil')],
            ];
        } elseif ($role === 'admin') {
            $items = [
                ['href' => 'index.php?module=offre&action=liste',        'label' => 'Accueil',  'icon' => 'accueil',  'active' => ($module === 'offre')],
                ['href' => 'index.php?module=admin&action=commerces',    'label' => 'Commerces', 'icon' => 'commerce', 'active' => ($module === 'admin')],
            ];
        } else {
            $items = [
                ['href' => 'index.php?module=offre&action=liste',                 'label' => 'Accueil',  'icon' => 'accueil',    'active' => ($module === 'offre' && $action === 'liste')],
                ['href' => 'index.php?module=panier&action=liste','label' => 'Panier','icon' => 'sac', 'active' => ($module === 'panier')],
                ['href' => 'index.php?module=reservation&action=liste',    'label' => 'Réserv.',  'icon' => 'calendrier', 'active' => ($module === 'reservation')],
                ['href' => 'index.php?module=favori&action=liste',                'label' => 'Favoris',  'icon' => 'coeur',      'active' => ($module === 'favori')],
                ['href' => 'index.php?module=profil&action=voir',                 'label' => 'Profil',   'icon' => 'utilisateur','active' => ($module === 'profil')],
            ];
        }

        $html = '<nav class="w-100 bg-white border-top py-2 px-2 d-flex justify-content-around align-items-center">';

        foreach ($items as $item) {
            $actif = !empty($item['active']);
            $classesLien = $actif
                ? 'text-decoration-none d-flex flex-column align-items-center gap-1 text-gachi fw-bold'
                : 'text-decoration-none d-flex flex-column align-items-center gap-1 text-secondary fw-medium';
            $couleur = $actif ? '#4d7743' : '#6c757d';

            $html .= '
            <a href="' . htmlspecialchars((string) $item['href'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" class="' . $classesLien . '" style="min-width: 52px;">
                ' . $this->icone_svg((string) $item['icon'], $couleur) . '
                <span style="font-size: 0.7rem; line-height: 1.1;">' . htmlspecialchars((string) $item['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>
            </a>';
        }

        $html .= '</nav>';

        return $html;
    }

    private function icone_svg(string $icon, string $couleur): string
    {
        $attrs = 'width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="' . htmlspecialchars($couleur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"';

        switch ($icon) {
            case 'sac':
                return '<svg ' . $attrs . '><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>';

            case 'calendrier':
                return '<svg ' . $attrs . '><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>';

            case 'graphique':
                return '<svg ' . $attrs . '><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>';

            case 'coeur':
                return '<svg ' . $attrs . '><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>';

            case 'commerce':
                return '<svg ' . $attrs . '><path d="M3 9l1-5h16l1 5"></path><path d="M5 9v11h14V9"></path><path d="M9 20v-6h6v6"></path></svg>';

            case 'utilisateur':
                return '<svg ' . $attrs . '><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>';

            case 'accueil':
            default:
                return '<svg ' . $attrs . '><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>';
        }
    }
}