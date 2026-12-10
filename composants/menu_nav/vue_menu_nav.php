<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

class Vue_menu_nav
{
    private string $affichage = '';

    public function __construct()
    {
        $module = (string) ($_GET['module'] ?? '');
        $action = (string) ($_GET['action'] ?? '');

        $est_accueil_offres = ($module === 'offre' && $action === 'liste');
        $est_reservations = ($module === 'reservation');
        $est_profil = ($module === 'connexion' || $module === 'profil');

        $style_base = 'display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none; font-size: 0.72rem; gap: 3px; padding-top: 4px; padding-bottom: 4px; min-width: 52px;';

        $couleur_accueil = $est_accueil_offres ? '#4d7743;' : '#6b726c;';
        $poids_accueil = $est_accueil_offres ? '600;' : '500;';

        $couleur_paniers = '#6b726c;';
        $poids_paniers = '500;';

        $couleur_reserv = $est_reservations ? '#4d7743;' : '#6b726c;';
        $poids_reserv = $est_reservations ? '600;' : '500;';

        $couleur_favoris = '#6b726c;';
        $poids_favoris = '500;';

        $couleur_profil = $est_profil ? '#4d7743;' : '#6b726c;';
        $poids_profil = $est_profil ? '600;' : '500;';

        $icone_accueil = '
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 10.5L12 3l9 7.5"></path>
            <path d="M5 9.5V20h14V9.5"></path>
        </svg>';

        $icone_paniers = '
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 7h12l-1 13H7L6 7z"></path>
            <path d="M9 7a3 3 0 0 1 6 0"></path>
        </svg>';

        $icone_reserv = '
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="17" rx="2"></rect>
            <line x1="3" y1="9" x2="21" y2="9"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="16" y1="2" x2="16" y2="6"></line>
        </svg>';

        $icone_favoris = '
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 20.5s-7.5-4.7-9.5-9.2C1 8.1 3.3 5 6.6 5c2 0 3.8 1 5.4 2.7C13.6 6 15.4 5 17.4 5c3.3 0 5.6 3.1 4.1 6.3-2 4.5-9.5 9.2-9.5 9.2z"></path>
        </svg>';

        $icone_profil = '
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6"></path>
        </svg>';

        $lien_publier = '';
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'commercant') {
            $lien_publier = '
            <a href="index.php?module=offre&action=publier"
               style="' . $style_base . ' color: #4d7743; font-weight: 600;">
                <span>+</span>
                <span>Publier</span>
            </a>';
        }

        $this->affichage = '
        <nav aria-label="Navigation principale"
             style="width: 100%; background-color: #ffffff; border-top: 1px solid #e2e6e1; padding-top: 8px; padding-bottom: 8px; padding-left: 10px; padding-right: 10px; display: flex; align-items: center; justify-content: space-around; margin-top: auto;">
            <a href="index.php?module=offre&action=liste"
               style="' . $style_base . ' color: ' . $couleur_accueil . ' font-weight: ' . $poids_accueil . '">
                ' . $icone_accueil . '
                <span>Accueil</span>
            </a>
            <a href="index.php?module=offre&action=liste"
               style="' . $style_base . ' color: ' . $couleur_paniers . ' font-weight: ' . $poids_paniers . '">
                ' . $icone_paniers . '
                <span>Paniers</span>
            </a>
            <a href="index.php?module=reservation&action=confirmation"
               style="' . $style_base . ' color: ' . $couleur_reserv . ' font-weight: ' . $poids_reserv . '">
                ' . $icone_reserv . '
                <span>Réserv.</span>
            </a>
            <a href="index.php?module=offre&action=liste"
               style="' . $style_base . ' color: ' . $couleur_favoris . ' font-weight: ' . $poids_favoris . '">
                ' . $icone_favoris . '
                <span>Favoris</span>
            </a>
            ' . $lien_publier . '
            <a href="index.php?module=profil&action=voir"
               style="' . $style_base . ' color: ' . $couleur_profil . ' font-weight: ' . $poids_profil . '">
                ' . $icone_profil . '
                <span>Profil</span>
            </a>
        </nav>';
    }

    public function getAffichage(): string
    {
        return $this->affichage;
    }
}