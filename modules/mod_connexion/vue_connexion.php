<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../vue_generique.php';

class Vue_connexion extends Vue_Generique
{
    public function __construct()
    {
        parent::__construct();
    }

    private function jeton(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e((string) ($_SESSION['csrf_token'] ?? '')) . '">';
    }

    private function ouvrir_cadre_mobile(): string
    {
        return '
    <div class="page-mobile">
        <div class="cadre-mobile">
            <div class="contenu-mobile p-4">';
    }

    private function fermer_cadre_mobile(): string
    {
        return '
            </div>
        </div>
    </div>';
    }

    private function en_tete_ecran(string $titre): string
    {
        return '
        <div class="mb-2 flex-shrink-0">
            <h1 class="h3 fw-bold mb-0" style="color: #1a1f1b;">' . e($titre) . '</h1>
        </div>';
    }

    private function logo_0gachi(int $largeur = 220): string
    {
        return '
        <div class="d-flex justify-content-center my-3 flex-shrink-0">
            <img src="assets/logo-0gachi.png"
                 alt="0Gachi"
                 class="img-fluid mx-auto"
                 style="width: 100%;
                        max-width: ' . $largeur . 'px;
                        height: auto;
                        mix-blend-mode: multiply;">
        </div>';
    }

    private function selecteur_profil(string $actif, string $lien_habitant, string $lien_commercant): string
    {
        $est_habitant = ($actif === 'habitant');

        $classe_habitant = $est_habitant ? 'btn btn-sm btn-gachi fw-semibold rounded-3' : 'btn btn-sm btn-white bg-white border fw-medium rounded-3';
        $classe_commercant = !$est_habitant ? 'btn btn-sm btn-gachi fw-semibold rounded-3' : 'btn btn-sm btn-white bg-white border fw-medium rounded-3';

        return '
        <div class="row g-2 mb-4 flex-shrink-0">
            <div class="col-6">
                <a href="' . e($lien_habitant) . '" class="' . $classe_habitant . ' w-100 py-2">Habitant</a>
            </div>
            <div class="col-6">
                <a href="' . e($lien_commercant) . '" class="' . $classe_commercant . ' w-100 py-2">Commerçant</a>
            </div>
        </div>';
    }

    private function icone_champ(string $nom): string
    {
        $attributs = 'width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4d7743" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"';

        switch ($nom) {
            case 'email':
                return '<svg ' . $attributs . '><rect x="2" y="4" width="20" height="16" rx="2"></rect><polyline points="22,6 12,13 2,6"></polyline></svg>';

            case 'mdp':
                return '<svg ' . $attributs . '><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>';

            case 'nom_commerce':
                return '<svg ' . $attributs . '><path d="M3 9l1-5h16l1 5"></path><path d="M5 9v11h14V9"></path><path d="M9 20v-6h6v6"></path></svg>';

            case 'adresse':
                return '<svg ' . $attributs . '><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>';

            case 'prenom':
            case 'nom':
            default:
                return '<svg ' . $attributs . '><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>';
        }
    }

    private function libelle_avec_etoile_rouge(string $texte_libelle, bool $obligatoire): string
    {
        if (!$obligatoire) {
            return e($texte_libelle);
        }

        $etoile_rouge = '<span style="color: var(--c-accent); font-weight: 600;">*</span>';

        if (substr($texte_libelle, -2) === ' *') {
            $base = substr($texte_libelle, 0, -2);
            return e($base) . ' ' . $etoile_rouge;
        }

        return e($texte_libelle) . ' ' . $etoile_rouge;
    }

    private function champ_maquette(string $libelle, string $nom, string $type = 'text', string $valeur = '', bool $obligatoire = true): string
    {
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
            : 'position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #7a837b; font-size: 0.95rem; pointer-events: none; margin-bottom: 0;';

        return '
        <div class="input-group mb-3 flex-shrink-0">
            <span class="input-group-text bg-white border-0 rounded-start-4 ps-3 pe-2 py-3" style="color: #4d7743;">
                ' . $this->icone_champ($nom) . '
            </span>
            <div class="position-relative flex-grow-1">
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
                       oninput="var etiquette = this.previousElementSibling; if (etiquette) { etiquette.style.display = this.value.length > 0 ? \'none\' : \'block\'; }"
                       class="form-control bg-white border-0 rounded-end-4 rounded-start-0 py-3 px-3 shadow-none"
                       style="font-size: 0.95rem; color: #1f2620;">
            </div>
        </div>';
    }

    private function boutons_bas(string $texte_principal, string $type_principal, string $texte_secondaire, string $lien_secondaire): string
    {
        if ($type_principal === 'submit') {
            $bouton_primaire = '
            <button type="submit" class="btn btn-gachi w-100 fw-semibold rounded-4 py-2">
                ' . e($texte_principal) . '
            </button>';
        } else {
            $bouton_primaire = '
            <a href="' . e($type_principal) . '" class="btn btn-gachi w-100 fw-semibold rounded-4 py-2">
                ' . e($texte_principal) . '
            </a>';
        }

        $bouton_secondaire = '
        <a href="' . e($lien_secondaire) . '" class="btn btn-outline-gachi w-100 fw-semibold rounded-4 py-2">
            ' . e($texte_secondaire) . '
        </a>';

        return '
        <div class="d-grid gap-2 mt-auto pt-3 mb-2 flex-shrink-0">
            ' . $bouton_primaire . '
            ' . $bouton_secondaire . '
        </div>';
    }

    public function ecran_accueil(): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="d-flex flex-grow-1 align-items-center justify-content-center">
            ' . $this->logo_0gachi(320) . '
        </div>';

        echo $this->boutons_bas(
            'Se connecter',
            'index.php?module=connexion&action=connexion',
            'Créer mon compte',
            'index.php?module=connexion&action=inscription&type=habitant'
        );

        echo $this->fermer_cadre_mobile();
    }

    public function form_connexion(string $email = ''): void
    {
        $profil_actif = 'habitant';
        if (isset($_GET['profil']) && in_array($_GET['profil'], ['commercant', 'admin'], true)) {
            $profil_actif = (string) $_GET['profil'];
        }
        $est_admin = ($profil_actif === 'admin');

        echo $this->ouvrir_cadre_mobile();

        echo '<div class="d-flex flex-column flex-grow-1 min-h-0">';
        echo $this->en_tete_ecran($est_admin ? 'Connexion administrateur' : 'Connexion');
        echo $this->logo_0gachi(260);
        if (!$est_admin) {
            echo $this->selecteur_profil(
                $profil_actif,
                'index.php?module=connexion&action=connexion&profil=habitant',
                'index.php?module=connexion&action=connexion&profil=commercant'
            );
        }

        echo '<form method="post" action="index.php?module=connexion&action=connexion&profil=' . e($profil_actif) . '" class="d-flex flex-column flex-grow-1 min-h-0">';
        echo $this->jeton();
        echo '<input type="hidden" name="profil" value="' . e($profil_actif) . '">';
        echo '<div class="flex-grow-1 overflow-auto">';
        echo $this->champ_maquette('Adresse e-mail *', 'email', 'email', $email, true);
        echo $this->champ_maquette('Mot de passe *', 'mdp', 'password', '', true);
        if (!$est_admin) {
            echo '<p class="text-center small mb-0"><a href="index.php?module=connexion&action=connexion&profil=admin" class="text-gachi">Espace administrateur</a></p>';
        }
        echo '</div>';
        if ($est_admin) {
            echo $this->boutons_bas(
                'Se connecter',
                'submit',
                'Retour',
                'index.php?module=connexion&action=connexion'
            );
        } else {
            echo $this->boutons_bas(
                'Se connecter',
                'submit',
                'Créer un compte',
                'index.php?module=connexion&action=inscription&type=' . $profil_actif
            );
        }
        echo '</form>';
        echo '</div>';

        echo $this->fermer_cadre_mobile();
    }

    public function form_inscription(string $type, array $valeurs = []): void
    {
        $valeur = static fn(string $cle): string => (string) ($valeurs[$cle] ?? '');

        $est_commercant = ($type === 'commercant');
        $profil_actif = $est_commercant ? 'commercant' : 'habitant';

        echo $this->ouvrir_cadre_mobile();

        echo '<div class="d-flex flex-column flex-grow-1 min-h-0">';
        echo $this->en_tete_ecran('Inscription');
        echo $this->logo_0gachi(220);
        echo $this->selecteur_profil(
            $profil_actif,
            'index.php?module=connexion&action=inscription&type=habitant',
            'index.php?module=connexion&action=inscription&type=commercant'
        );

        echo '<form method="post" action="index.php?module=connexion&action=inscription&type=' . e($type) . '" class="d-flex flex-column flex-grow-1 min-h-0">';
        echo $this->jeton();
        echo '<div class="flex-grow-1 overflow-auto">';

        if ($est_commercant) {
            echo $this->champ_maquette('Nom du commerce *', 'nom_commerce', 'text', $valeur('nom_commerce'), true);
            echo $this->champ_maquette('Adresse *', 'adresse', 'text', $valeur('adresse'), true);
            echo $this->champ_maquette('Adresse e-mail *', 'email', 'email', $valeur('email'), true);
            echo $this->champ_maquette('Mot de passe *', 'mdp', 'password', '', true);
        } else {
            echo $this->champ_maquette('Prénom *', 'prenom', 'text', $valeur('prenom'), true);
            echo $this->champ_maquette('Nom *', 'nom', 'text', $valeur('nom'), true);
            echo $this->champ_maquette('Adresse e-mail *', 'email', 'email', $valeur('email'), true);
            echo $this->champ_maquette('Mot de passe *', 'mdp', 'password', '', true);
        }

        echo '</div>';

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

    public function message(string $texte, string $type = 'danger'): void
    {
        $classe_alerte = ($type === 'success') ? 'alert-success' : 'alert-danger';

        echo '
        <div class="w-100 px-3 pt-2 d-flex justify-content-center">
            <div class="alert ' . $classe_alerte . ' w-100 rounded-3 py-2 px-3 small mb-0" style="max-width: 390px;">
                ' . e($texte) . '
            </div>
        </div>';
    }

    public function deja_connecte(string $nom): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="my-auto text-center">
            ' . $this->logo_0gachi(260) . '
            <p class="mb-4" style="color: #1f2620;">
                Vous êtes déjà connecté : <strong class="text-gachi">' . e($nom) . '</strong>.
            </p>
            <div class="d-grid gap-2">
                <a href="index.php?module=offre&action=liste" class="btn btn-gachi fw-semibold rounded-4 py-2">
                    Voir les offres
                </a>
                <a href="index.php?module=connexion&action=deconnexion" class="btn btn-outline-gachi fw-semibold rounded-4 py-2">
                    Se déconnecter
                </a>
            </div>
        </div>';

        echo $this->fermer_cadre_mobile();
    }
}