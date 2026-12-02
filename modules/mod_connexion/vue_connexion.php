<?php
if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once('./vue_generique.php');

class Vue_connexion extends Vue_Generique {
    public function __construct() {
        parent::__construct();
    }

    private function jeton() {
        return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
    }

    private function ouvrir_cadre_mobile() {
        return '
        <div style="width: 100%; padding-top: 16px; padding-bottom: 16px; padding-left: 16px; padding-right: 16px; display: flex; justify-content: center; align-items: center; min-height: 100dvh; background-color: #e6e7e6;">
            <div style="width: 100%; max-width: 390px; min-height: 84dvh; padding-top: 24px; padding-bottom: 24px; padding-left: 22px; padding-right: 22px; border-radius: 22px; display: flex; flex-direction: column; background-color: #eef3ec;">';
    }

    private function fermer_cadre_mobile() {
        return '
            </div>
        </div>';
    }

    private function en_tete_ecran($titre) {
        return '
        <div style="margin-bottom: 14px;">
            <h1 style="font-size: 1.55rem; font-weight: 700; color: #1a1f1b; margin-top: 0; margin-bottom: 0;">
                ' . e($titre) . '
            </h1>
        </div>';
    }

    private function logo_0gachi($largeur = 220) {
        return '
        <div style="text-align: center; margin-top: 18px; margin-bottom: 22px;">
            <img src="assets/logo-0gachi.png"
                 alt="0Gachi"
                 style="max-width: ' . (int) $largeur . 'px; width: 100%; height: auto; mix-blend-mode: multiply;">
        </div>';
    }

    private function selecteur_profil($actif, $lien_habitant, $lien_commercant) {
        $est_habitant = ($actif === 'habitant');

        $style_habitant = $est_habitant
            ? 'background-color: #557b49; color: #ffffff; font-weight: 600;'
            : 'background-color: transparent; color: #2b332c; font-weight: 500;';

        $style_commercant = !$est_habitant
            ? 'background-color: #557b49; color: #ffffff; font-weight: 600;'
            : 'background-color: transparent; color: #2b332c; font-weight: 500;';

        return '
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; background-color: #e2e9df; padding: 4px; border-radius: 14px; margin-bottom: 18px;">
            <a href="' . e($lien_habitant) . '"
               style="text-align: center; text-decoration: none; padding-top: 9px; padding-bottom: 9px; padding-left: 12px; padding-right: 12px; border-radius: 11px; font-size: 0.92rem; ' . $style_habitant . '">
                Habitant
            </a>
            <a href="' . e($lien_commercant) . '"
               style="text-align: center; text-decoration: none; padding-top: 9px; padding-bottom: 9px; padding-left: 12px; padding-right: 12px; border-radius: 11px; font-size: 0.92rem; ' . $style_commercant . '">
                Commerçant
            </a>
        </div>';
    }

    private function libelle_avec_etoile_rouge($texte_libelle, $obligatoire) {
        if (!$obligatoire) {
            return e($texte_libelle);
        }

        $etoile_rouge = '<span style="color: #dc3545; font-weight: 600;">*</span>';

        if (substr($texte_libelle, -2) === ' *') {
            $base = substr($texte_libelle, 0, -2);
            return e($base) . ' ' . $etoile_rouge;
        }

        return e($texte_libelle) . ' ' . $etoile_rouge;
    }

    private function champ_maquette($libelle, $nom, $type = 'text', $valeur = '', $obligatoire = true) {
        $autocomplete = '';
        if ($nom === 'email') {
            $autocomplete = ' autocomplete="email"';
        } elseif ($nom === 'mdp') {
            $autocomplete = ' autocomplete="current-password"';
        }

        $attribut_requis = $obligatoire ? ' required' : '';
        $libelle_html = $this->libelle_avec_etoile_rouge($libelle, $obligatoire);
        $a_valeur = ($valeur !== '');

        $style_libelle = $a_valeur
            ? 'display: none;'
            : 'position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #7a837b; font-size: 0.95rem; pointer-events: none; margin-bottom: 0;';

        return '
        <div style="margin-bottom: 12px; position: relative;">
            <label for="' . e($nom) . '" style="' . $style_libelle . '">
                ' . $libelle_html . '
            </label>
            <input type="' . e($type) . '"
                   id="' . e($nom) . '"
                   name="' . e($nom) . '"
                   value="' . e($valeur) . '"
                   aria-label="' . e($libelle) . '"'
            . $autocomplete
            . $attribut_requis . '
                   oninput="var lbl = this.previousElementSibling; if (lbl) { lbl.style.display = this.value.length > 0 ? \'none\' : \'block\'; }"
                   style="width: 100%; background-color: #ffffff; color: #1f2620; border: none; border-radius: 14px; padding-top: 13px; padding-bottom: 13px; padding-left: 16px; padding-right: 16px; font-size: 0.95rem; outline: none;">
        </div>';
    }

    private function champ_allergenes($valeur = '') {
        $a_valeur = ($valeur !== '');

        $style_libelle = $a_valeur
            ? 'display: none;'
            : 'position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #7a837b; font-size: 0.95rem; pointer-events: none; margin-bottom: 0;';

        return '
        <div style="margin-bottom: 12px; position: relative;">
            <label for="allergenes" style="' . $style_libelle . '">
                Allergènes
            </label>
            <input type="text"
                   id="allergenes"
                   name="allergenes"
                   value="' . e($valeur) . '"
                   aria-label="Allergènes"
                   oninput="var lbl = this.previousElementSibling; if (lbl) { lbl.style.display = this.value.length > 0 ? \'none\' : \'block\'; }"
                   style="width: 100%; background-color: #ffffff; color: #1f2620; border: none; border-radius: 14px; padding-top: 13px; padding-bottom: 13px; padding-left: 16px; padding-right: 38px; font-size: 0.95rem; outline: none;">
            <span style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #5a635b; font-size: 1.1rem; pointer-events: none;">
                ›
            </span>
        </div>';
    }

    private function boutons_bas($texte_principal, $type_principal, $texte_secondaire, $lien_secondaire) {
        $bouton_primaire = '';
        if ($type_principal === 'submit') {
            $bouton_primaire = '
            <button type="submit"
                    style="width: 100%; background-color: #557b49; color: #ffffff; border: none; border-radius: 14px; padding-top: 13px; padding-bottom: 13px; padding-left: 16px; padding-right: 16px; font-size: 0.98rem; font-weight: 600; cursor: pointer;">
                ' . e($texte_principal) . '
            </button>';
        } else {
            $bouton_primaire = '
            <a href="' . e($type_principal) . '"
               style="display: block; text-align: center; text-decoration: none; width: 100%; background-color: #557b49; color: #ffffff; border: none; border-radius: 14px; padding-top: 13px; padding-bottom: 13px; padding-left: 16px; padding-right: 16px; font-size: 0.98rem; font-weight: 600;">
                ' . e($texte_principal) . '
            </a>';
        }

        $bouton_secondaire = '
        <a href="' . e($lien_secondaire) . '"
           style="display: block; text-align: center; text-decoration: none; width: 100%; background-color: #ffffff; color: #2f4f27; border: 2px solid #557b49; border-radius: 14px; padding-top: 12px; padding-bottom: 12px; padding-left: 16px; padding-right: 16px; font-size: 0.98rem; font-weight: 600;">
            ' . e($texte_secondaire) . '
        </a>';

        return '
        <div style="display: grid; gap: 12px; margin-top: auto; padding-top: 24px; margin-bottom: 21px;">
            ' . $bouton_primaire . '
            ' . $bouton_secondaire . '
        </div>';
    }

    public function ecran_accueil() {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div style="margin-top: 48px; padding-top: 16px; text-align: center;">
            ' . $this->logo_0gachi(350) . '
        </div>';

        echo $this->boutons_bas(
            'Se connecter',
            'index.php?module=connexion&action=connexion',
            'Créer mon compte',
            'index.php?module=connexion&action=inscription&type=habitant'
        );

        echo $this->fermer_cadre_mobile();
    }

    public function form_connexion($email = '') {
        $profil_actif = 'habitant';
        if (isset($_GET['profil']) && $_GET['profil'] === 'commercant') {
            $profil_actif = 'commercant';
        }

        echo $this->ouvrir_cadre_mobile();

        echo '<div style="display: flex; flex-direction: column; flex-grow: 1;">';
        echo $this->en_tete_ecran('Connexion');
        echo $this->logo_0gachi(300);
        echo $this->selecteur_profil(
            $profil_actif,
            'index.php?module=connexion&action=connexion&profil=habitant',
            'index.php?module=connexion&action=connexion&profil=commercant'
        );

        echo '
        <form method="post" action="index.php?module=connexion&action=connexion&profil=' . e($profil_actif) . '" style="display: flex; flex-direction: column; flex-grow: 1;">';
        echo $this->jeton();
        echo '<input type="hidden" name="profil" value="' . e($profil_actif) . '">';
        echo $this->champ_maquette('Adresse e-mail *', 'email', 'email', $email, true);
        echo $this->champ_maquette('Mot de passe *', 'mdp', 'password', '', true);
        echo $this->boutons_bas(
            'Se connecter',
            'submit',
            'Créer un compte',
            'index.php?module=connexion&action=inscription&type=' . $profil_actif
        );
        echo '</form>';
        echo '</div>';

        echo $this->fermer_cadre_mobile();
    }

    public function form_inscription($type, $valeurs = []) {
        $v = function ($cle) use ($valeurs) {
            return isset($valeurs[$cle]) ? $valeurs[$cle] : '';
        };

        $est_commercant = ($type === 'commercant');
        $profil_actif = $est_commercant ? 'commercant' : 'habitant';

        echo $this->ouvrir_cadre_mobile();

        echo '<div style="display: flex; flex-direction: column; flex-grow: 1;">';
        echo $this->en_tete_ecran('Inscription');
        echo $this->logo_0gachi(300);
        echo $this->selecteur_profil(
            $profil_actif,
            'index.php?module=connexion&action=inscription&type=habitant',
            'index.php?module=connexion&action=inscription&type=commercant'
        );

        echo '
        <form method="post" action="index.php?module=connexion&action=inscription&type=' . e($type) . '" style="display: flex; flex-direction: column; flex-grow: 1;">';
        echo $this->jeton();

        if ($est_commercant) {
            echo $this->champ_maquette('Nom du commerce *', 'nom_commerce', 'text', $v('nom_commerce'), true);
            echo $this->champ_maquette('Adresse *', 'adresse', 'text', $v('adresse'), true);
            echo $this->champ_maquette('Adresse e-mail *', 'email', 'email', $v('email'), true);
            echo $this->champ_maquette('Mot de passe *', 'mdp', 'password', '', true);
        } else {
            echo $this->champ_maquette('Prénom *', 'prenom', 'text', $v('prenom'), true);
            echo $this->champ_maquette('Nom *', 'nom', 'text', $v('nom'), true);
            echo $this->champ_maquette('Adresse e-mail *', 'email', 'email', $v('email'), true);
            echo $this->champ_maquette('Mot de passe *', 'mdp', 'password', '', true);
            echo $this->champ_allergenes($v('allergenes'));
        }

        $lien_deja_compte = 'index.php?module=connexion&action=connexion&profil=' . $profil_actif;

        echo $this->boutons_bas(
            'Créer mon compte',
            'submit',
            'J\'ai déjà un compte',
            $lien_deja_compte
        );
        echo '</form>';
        echo '</div>';

        echo $this->fermer_cadre_mobile();
    }

    public function message($texte, $type = 'danger') {
        $couleur_fond = ($type === 'success') ? '#d1e7dd' : '#f8d7da';
        $couleur_texte = ($type === 'success') ? '#0f5132' : '#842029';
        $couleur_bordure = ($type === 'success') ? '#badbcc' : '#f5c2c7';

        echo '
        <div style="width: 100%; padding-left: 16px; padding-right: 16px; padding-top: 10px; display: flex; justify-content: center;">
            <div style="width: 100%; max-width: 390px; background-color: ' . $couleur_fond . '; color: ' . $couleur_texte . '; border: 1px solid ' . $couleur_bordure . '; border-radius: 12px; padding-top: 10px; padding-bottom: 10px; padding-left: 14px; padding-right: 14px; font-size: 0.875rem;">
                ' . e($texte) . '
            </div>
        </div>';
    }

    public function deja_connecte($nom) {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div style="margin-top: auto; margin-bottom: auto; text-align: center;">
            ' . $this->logo_0gachi(300) . '
            <p style="margin-bottom: 20px; color: #1f2620;">
                Vous êtes déjà connecté : <strong style="color: #557b49;">' . e($nom) . '</strong>.
            </p>
            <div style="display: grid; gap: 10px;">
                <a href="index.php?module=offre&action=liste"
                   style="display: block; text-align: center; text-decoration: none; background-color: #557b49; color: #ffffff; font-weight: 600; border-radius: 14px; padding-top: 12px; padding-bottom: 12px;">
                    Voir les offres
                </a>
                <a href="index.php?module=connexion&action=deconnexion"
                   style="display: block; text-align: center; text-decoration: none; background-color: #ffffff; color: #2f4f27; border: 2px solid #557b49; border-radius: 14px; padding-top: 11px; padding-bottom: 11px; font-weight: 600;">
                    Se déconnecter
                </a>
            </div>
        </div>';
        echo $this->fermer_cadre_mobile();
    }
}