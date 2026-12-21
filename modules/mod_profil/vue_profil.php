<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../vue_generique.php';
require_once __DIR__ . '/../../composants/menu_nav/comp_menu_nav.php';

class Vue_profil extends Vue_Generique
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
                <div class="contenu-mobile pt-3 pb-2 px-3">';
    }

    private function fermer_cadre_mobile(): string
    {
        $menu = new Comp_menu_nav();

        return '
                </div>
                <div class="flex-shrink-0">
                    ' . $menu->affiche() . '
                </div>
            </div>
        </div>';
    }

    private function premiere_lettre_majuscule(string $texte): string
    {
        $texte = trim($texte);
        if ($texte === '') {
            return '';
        }

        if (function_exists('mb_substr') && function_exists('mb_strtoupper')) {
            $premiere = mb_substr($texte, 0, 1, 'UTF-8');
            return mb_strtoupper($premiere, 'UTF-8');
        }

        return strtoupper(substr($texte, 0, 1));
    }

    private function initiales(string $nom): string
    {
        $mots = preg_split('/\s+/', trim($nom)) ?: [];
        $initiales = '';

        foreach ($mots as $mot) {
            if ($mot !== '') {
                $initiales .= $this->premiere_lettre_majuscule($mot);
            }
            if (strlen($initiales) >= 2) {
                break;
            }
        }

        return $initiales !== '' ? $initiales : 'U';
    }

    private function icone_boutique(): string
    {
        return '
        <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#4d7743" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l1-5h16l1 5"></path>
            <path d="M5 9v11h14V9"></path>
            <path d="M9 20v-6h6v6"></path>
            <path d="M3 9a2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 4 0 2.5 2.5 0 0 0 4 0 2.5 2.5 0 0 0 5 0"></path>
        </svg>';
    }

    private function interrupteur_anime(string $identifiant_champ, string $classe_capsule, string $classe_rond, bool $actif): string
    {
        $etat_donnee = $actif ? '1' : '0';
        $couleur_fond = $actif ? '#4d7743' : '#c8d1c6';
        $decalage_rond = $actif ? 'translateX(16px)' : 'translateX(0px)';
        $code_clic = 'var capsule = this; var rond = capsule.querySelector(\'.' . $classe_rond . '\'); var champ = document.getElementById(\'' . $identifiant_champ . '\'); var est_actif = capsule.dataset.actif === \'1\'; var prochain_actif = !est_actif; capsule.dataset.actif = prochain_actif ? \'1\' : \'0\'; capsule.style.backgroundColor = prochain_actif ? \'#4d7743\' : \'#c8d1c6\'; rond.style.transform = prochain_actif ? \'translateX(16px)\' : \'translateX(0px)\'; if (champ) { champ.value = prochain_actif ? \'1\' : \'0\'; }';

        return '
        <input type="hidden" id="' . e($identifiant_champ) . '" name="' . e($identifiant_champ) . '" value="' . $etat_donnee . '">
        <div onclick="' . $code_clic . '"
             class="' . e($classe_capsule) . ' d-flex align-items-center rounded-pill p-1 flex-shrink-0"
             data-actif="' . $etat_donnee . '"
             style="width: 42px; height: 24px; background-color: ' . $couleur_fond . '; transition: background-color 0.2s ease; cursor: pointer;">
            <div class="' . e($classe_rond) . ' bg-white rounded-circle"
                 style="width: 18px; height: 18px; transform: ' . $decalage_rond . '; transition: transform 0.2s ease;"></div>
        </div>';
    }

    public function mes_avis(array $avis = []): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="mb-2 flex-shrink-0">
            <a href="index.php?module=profil&action=voir" class="text-decoration-none text-gachi fw-semibold small">
                ‹ Retour au profil
            </a>
        </div>
        <h1 class="h4 fw-bold mb-3 flex-shrink-0" style="color: #1a1f1b;">Mes avis</h1>';

        if (empty($avis)) {
            echo '
            <div class="card border-0 rounded-4 p-4 text-center flex-shrink-0">
                <div class="fw-semibold mb-1" style="color: #1a1f1b;">Aucun avis pour le moment</div>
                <div class="text-muted small">
                    Vous n\'avez pas encore mis d\'avis.
                </div>
            </div>';
        }

        echo $this->fermer_cadre_mobile();
    }

    public function avis_clients(array $avis = []): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="mb-2 flex-shrink-0">
            <a href="index.php?module=profil&action=voir" class="text-decoration-none text-gachi fw-semibold small">
                ‹ Retour au profil
            </a>
        </div>
        <h1 class="h4 fw-bold mb-3 flex-shrink-0" style="color: #1a1f1b;">Avis clients</h1>';

        if (empty($avis)) {
            echo '
            <div class="card border-0 rounded-4 p-4 text-center flex-shrink-0">
                <div class="fw-semibold mb-1" style="color: #1a1f1b;">Aucun avis pour le moment</div>
                <div class="text-muted small">
                    Personne n\'a encore mis d\'avis à votre commerce.
                </div>
            </div>';
        }

        echo $this->fermer_cadre_mobile();
    }

    public function preferences_notifications(array $preferences, string $message_succes = '', string $message_erreur = ''): void
    {
        $email_actif = (bool)($preferences['email'] ?? true);
        $push_actif = (bool)($preferences['push'] ?? true);
        $jours_actifs = (isset($preferences['jours']) && is_array($preferences['jours'])) ? $preferences['jours'] : [];
        $jeton_csrf = e((string)($_SESSION['csrf_token'] ?? ''));

        $jours_semaine = [
            'lundi' => 'Lun',
            'mardi' => 'Mar',
            'mercredi' => 'Mer',
            'jeudi' => 'Jeu',
            'vendredi' => 'Ven',
            'samedi' => 'Sam',
            'dimanche' => 'Dim'
        ];

        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="mb-2 flex-shrink-0">
            <a href="index.php?module=profil&action=voir" class="text-decoration-none text-gachi fw-semibold small">
                ‹ Retour au profil
            </a>
        </div>
        <h1 class="h4 fw-bold mb-3 flex-shrink-0" style="color: #1a1f1b;">Préférences de notifications</h1>';

        if ($message_erreur !== '') {
            echo '<div class="alert alert-danger py-2 px-3 small mb-2 flex-shrink-0">' . e($message_erreur) . '</div>';
        }

        if ($message_succes !== '') {
            echo '<div class="alert alert-success py-2 px-3 small mb-2 flex-shrink-0">' . e($message_succes) . '</div>';
        }

        echo '<form method="post" action="index.php?module=profil&action=preferences_notifications" class="d-flex flex-column flex-grow-1">';
        echo '<input type="hidden" name="csrf_token" value="' . $jeton_csrf . '">';

        echo '<div class="card border-0 rounded-4 overflow-hidden mb-3 flex-shrink-0">';

        echo '
        <div class="p-3 border-bottom">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="fw-semibold small" style="color: #1a1f1b;">E-mail</div>
                ' . $this->interrupteur_anime('email_actif', 'pref-email-capsule', 'pref-email-rond', $email_actif) . '
            </div>
            <div class="text-muted small mt-1">
                Recevez un récapitulatif de vos réservations, confirmations de retrait et alertes par e-mail.
            </div>
        </div>';

        echo '
        <div class="p-3 border-bottom">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="fw-semibold small" style="color: #1a1f1b;">Notifications push</div>
                ' . $this->interrupteur_anime('push_actif', 'pref-push-capsule', 'pref-push-rond', $push_actif) . '
            </div>
            <div class="text-muted small mt-1">
                Soyez averti en temps réel lorsqu\'un panier correspond à vos recherches ou qu\'un créneau approche.
            </div>
        </div>';

        echo '
        <div class="p-3">
            <div class="fw-semibold small" style="color: #1a1f1b;">Rappel quotidien</div>
            <div class="text-muted small mt-1 mb-3">
                Choisissez les jours où vous souhaitez recevoir un rappel quotidien pour consulter ou récupérer vos paniers.
            </div>
            <div class="d-flex flex-wrap gap-2">';

        foreach ($jours_semaine as $cle_jour => $libelle_jour) {
            $est_coche = in_array($cle_jour, $jours_actifs, true);
            $attribut_coche = $est_coche ? ' checked' : '';
            echo '
                <label class="btn btn-sm ' . ($est_coche ? 'btn-gachi' : 'btn-outline-blanc') . ' rounded-3 px-2 py-1 small fw-semibold"
                       onclick="var input = this.querySelector(\'input\'); if (input) { var prochain = !input.checked; input.checked = prochain; this.className = \'btn btn-sm rounded-3 px-2 py-1 small fw-semibold \' + (prochain ? \'btn-gachi\' : \'btn-outline-blanc\'); }"
                       style="cursor: pointer;">
                    <input type="checkbox" name="jours_rappel[]" value="' . e($cle_jour) . '"' . $attribut_coche . ' style="display: none;">
                    ' . e($libelle_jour) . '
                </label>';
        }

        echo '
            </div>
        </div>';

        echo '</div>';

        echo '
        <div class="mt-auto mb-2 flex-shrink-0">
            <button type="submit" class="btn btn-gachi w-100 fw-semibold rounded-3 py-2">
                Enregistrer mes préférences
            </button>
        </div>';

        echo '</form>';

        echo $this->fermer_cadre_mobile();
    }

    public function aide_contact(string $role = 'habitant'): void
    {
        $est_commercant = ($role === 'commercant');

        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="mb-2 flex-shrink-0">
            <a href="index.php?module=profil&action=voir" class="text-decoration-none text-gachi fw-semibold small">
                ‹ Retour au profil
            </a>
        </div>
        <h1 class="h4 fw-bold mb-3 flex-shrink-0" style="color: #1a1f1b;">Aide et contact</h1>';

        if ($est_commercant) {
            echo '
            <div class="card border-0 rounded-4 p-3 mb-3 flex-shrink-0">
                <div class="fw-semibold small mb-1" style="color: #1a1f1b;">Gestion des paniers et retraits</div>
                <div class="text-muted small mb-2">
                    Publiez vos paniers avant l\'ouverture de votre créneau et mettez à jour les quantités disponibles en cas de stock écoulé.
                </div>
                <div class="text-muted small">
                    Utilisez la visibilité du commerce sur votre profil pour mettre temporairement votre boutique en pause.
                </div>
            </div>

            <div class="card border-0 rounded-4 p-3 flex-shrink-0">
                <div class="fw-semibold small mb-1" style="color: #1a1f1b;">Support commerçants 0Gachi</div>
                <div class="text-muted small mb-2">
                    Besoin d\'aide sur une réservation client, un souci de créneau ou vos informations de boutique ?
                </div>
                <div class="small">
                    <span class="text-muted">E-mail :</span>
                    <strong style="color: #1a1f1b;">commercants@0gachi.fr</strong>
                </div>
                <div class="text-muted small mt-1">
                    Assistance dédiée aux partenaires du lundi au samedi.
                </div>
            </div>';
        } else {
            echo '
            <div class="card border-0 rounded-4 p-3 mb-3 flex-shrink-0">
                <div class="fw-semibold small mb-1" style="color: #1a1f1b;">Questions fréquentes</div>
                <div class="text-muted small mb-2">
                    Pensez à vérifier l\'horaire de retrait indiqué sur votre réservation et à vous présenter dans le créneau prévu.
                </div>
                <div class="text-muted small">
                    En cas d\'imprévu ou de panier indisponible sur place, notez la référence de votre réservation et contactez le support.
                </div>
            </div>

            <div class="card border-0 rounded-4 p-3 flex-shrink-0">
                <div class="fw-semibold small mb-1" style="color: #1a1f1b;">Contacter l\'équipe 0Gachi</div>
                <div class="text-muted small mb-2">
                    Une question sur votre compte, un retrait ou le fonctionnement de l\'application ?
                </div>
                <div class="small">
                    <span class="text-muted">E-mail :</span>
                    <strong style="color: #1a1f1b;">support@0gachi.fr</strong>
                </div>
                <div class="text-muted small mt-1">
                    Réponse sous 24 à 48 heures ouvrées.
                </div>
            </div>';
        }
        echo $this->fermer_cadre_mobile();
    }

    public function partager_commerce(string $nom_commerce, string $adresse = ''): void
    {
        $nom_propre = trim($nom_commerce) !== '' ? trim($nom_commerce) : 'Mon commerce';
        $adresse_propre = trim($adresse) !== '' ? trim($adresse) : 'Adresse non renseignée';
        $texte_partage = 'Retrouvez les paniers anti-gaspi de ' . $nom_propre
            . ($adresse_propre !== 'Adresse non renseignée' ? ' (' . $adresse_propre . ')' : '')
            . ' sur 0Gachi !';

        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="mb-2 flex-shrink-0">
            <a href="index.php?module=profil&action=voir" class="text-decoration-none text-gachi fw-semibold small">
                ‹ Retour au profil
            </a>
        </div>
        <h1 class="h4 fw-bold mb-3 flex-shrink-0" style="color: #1a1f1b;">Partager mon commerce</h1>';

        echo '
        <div class="card border-0 rounded-4 p-3 mb-3 flex-shrink-0">
            <div class="d-flex align-items-center gap-3 mb-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background-color: #dce7d8;">
                    ' . $this->icone_boutique() . '
                </div>
                <div class="min-w-0">
                    <div class="fw-bold" style="color: #1a1f1b;">' . e($nom_propre) . '</div>
                    <div class="text-muted small text-truncate">' . e($adresse_propre) . '</div>
                </div>
            </div>
            <div class="text-muted small">
                Faites connaître vos paniers anti-gaspi à vos clients habituels et aux habitants du quartier.
            </div>
        </div>

        <div class="card border-0 rounded-4 p-3 mb-3 flex-shrink-0">
            <div class="fw-semibold small mb-2" style="color: #1a1f1b;">Message à partager</div>
            <textarea id="texte_partage_commerce"
                      oninput="var info = document.getElementById(\'confirmation_copie\'); if (info) { info.style.display = \'none\'; }"
                      class="form-control form-control-sm mb-2"
                      rows="4"
                      style="background-color: #ffffff; resize: vertical;">' . e($texte_partage) . '</textarea>
            <button type="button"
                    onclick="var champ = document.getElementById(\'texte_partage_commerce\'); if (champ) { champ.select(); navigator.clipboard.writeText(champ.value); var info = document.getElementById(\'confirmation_copie\'); if (info) { info.style.display = \'block\'; } }"
                    class="btn btn-gachi btn-sm w-100 fw-semibold rounded-3 py-2">
                Copier le message
            </button>
            <div id="confirmation_copie" class="text-gachi small fw-semibold text-center mt-2" style="display: none;">
                Message copié dans le presse-papiers !
            </div>
        </div>';

        echo $this->fermer_cadre_mobile();
    }

    public function form_editer(array $utilisateur, array $valeurs = [], string $message_erreur = '', string $champ_actif = ''): void
    {
        $valeur = static fn(string $cle): string => (string)($valeurs[$cle] ?? '');

        $role = (string)($_SESSION['role'] ?? 'habitant');
        $est_habitant = ($role === 'habitant');
        $est_commercant = ($role === 'commercant');
        $email_actuel = (string)($utilisateur['email'] ?? '');
        $jeton_csrf = e((string)($_SESSION['csrf_token'] ?? ''));

        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="mb-2 flex-shrink-0">
            <a href="index.php?module=profil&action=voir" class="text-decoration-none text-gachi fw-semibold small">
                ‹ Retour au profil
            </a>
        </div>
        <h1 class="h4 fw-bold mb-3 flex-shrink-0" style="color: #1a1f1b;">
            ' . ($est_commercant ? 'Modifier mon commerce' : 'Modifier mon profil') . '
        </h1>';

        if ($message_erreur !== '') {
            echo '<div class="alert alert-danger py-2 px-3 small mb-2 flex-shrink-0">' . e($message_erreur) . '</div>';
        }

        echo '<div class="card border-0 rounded-4 overflow-hidden flex-shrink-0">';

        if ($est_habitant) {
            $affichage_prenom = ($champ_actif === 'prenom') ? 'block' : 'none';
            echo '
            <div onclick="var element = document.getElementById(\'zone_prenom\'); if (element) { element.style.display = (element.style.display === \'none\') ? \'block\' : \'none\'; }"
                 class="d-flex align-items-center justify-content-between py-2 px-3 border-bottom" style="cursor: pointer;">
                <div>
                    <div class="fw-semibold small" style="color: #1a1f1b;">Prénom</div>
                    <div class="text-muted small">' . e($valeur('prenom')) . '</div>
                </div>
                <span class="text-muted fs-5">›</span>
            </div>
            <form id="zone_prenom" method="post" action="index.php?module=profil&action=editer"
                  class="py-2 px-3 border-bottom" style="display: ' . $affichage_prenom . '; background-color: #f8faf7;">
                <input type="hidden" name="csrf_token" value="' . $jeton_csrf . '">
                <input type="hidden" name="champ_cible" value="prenom">
                <input type="text" name="prenom" value="' . e($valeur('prenom')) . '" placeholder="Nouveau prénom"
                       class="form-control form-control-sm mb-2">
                <button type="submit" class="btn btn-gachi btn-sm w-100 fw-semibold">Enregistrer</button>
            </form>';

            $affichage_nom = ($champ_actif === 'nom') ? 'block' : 'none';
            echo '
            <div onclick="var element = document.getElementById(\'zone_nom\'); if (element) { element.style.display = (element.style.display === \'none\') ? \'block\' : \'none\'; }"
                 class="d-flex align-items-center justify-content-between py-2 px-3 border-bottom" style="cursor: pointer;">
                <div>
                    <div class="fw-semibold small" style="color: #1a1f1b;">Nom</div>
                    <div class="text-muted small">' . e($valeur('nom')) . '</div>
                </div>
                <span class="text-muted fs-5">›</span>
            </div>
            <form id="zone_nom" method="post" action="index.php?module=profil&action=editer"
                  class="py-2 px-3 border-bottom" style="display: ' . $affichage_nom . '; background-color: #f8faf7;">
                <input type="hidden" name="csrf_token" value="' . $jeton_csrf . '">
                <input type="hidden" name="champ_cible" value="nom">
                <input type="text" name="nom" value="' . e($valeur('nom')) . '" placeholder="Nouveau nom"
                       class="form-control form-control-sm mb-2">
                <button type="submit" class="btn btn-gachi btn-sm w-100 fw-semibold">Enregistrer</button>
            </form>';
        }

        if ($est_commercant) {
            $affichage_commerce = ($champ_actif === 'commerce') ? 'block' : 'none';
            echo '
            <div onclick="var element = document.getElementById(\'zone_commerce\'); if (element) { element.style.display = (element.style.display === \'none\') ? \'block\' : \'none\'; }"
                 class="d-flex align-items-center justify-content-between py-2 px-3 border-bottom" style="cursor: pointer;">
                <div>
                    <div class="fw-semibold small" style="color: #1a1f1b;">Informations du commerce</div>
                    <div class="text-muted small">' . e($valeur('nom_commerce')) . ' — ' . e($valeur('adresse')) . '</div>
                </div>
                <span class="text-muted fs-5">›</span>
            </div>
            <form id="zone_commerce" method="post" action="index.php?module=profil&action=editer"
                  class="py-2 px-3 border-bottom" style="display: ' . $affichage_commerce . '; background-color: #f8faf7;">
                <input type="hidden" name="csrf_token" value="' . $jeton_csrf . '">
                <input type="hidden" name="champ_cible" value="commerce">
                <input type="text" name="nom_commerce" value="' . e($valeur('nom_commerce')) . '" placeholder="Nom du commerce"
                       class="form-control form-control-sm mb-2">
                <input type="text" name="adresse" value="' . e($valeur('adresse')) . '" placeholder="Adresse du commerce"
                       class="form-control form-control-sm mb-2">
                <button type="submit" class="btn btn-gachi btn-sm w-100 fw-semibold">Enregistrer</button>
            </form>';
        }

        $affichage_email = ($champ_actif === 'email') ? 'block' : 'none';
        echo '
        <div onclick="var element = document.getElementById(\'zone_email\'); if (element) { element.style.display = (element.style.display === \'none\') ? \'block\' : \'none\'; }"
             class="d-flex align-items-center justify-content-between py-2 px-3 border-bottom" style="cursor: pointer;">
            <div>
                <div class="fw-semibold small" style="color: #1a1f1b;">Adresse e-mail</div>
                <div class="text-muted small">' . e($email_actuel) . '</div>
            </div>
            <span class="text-muted fs-5">›</span>
        </div>
        <form id="zone_email" method="post" action="index.php?module=profil&action=editer"
              class="py-2 px-3 border-bottom" style="display: ' . $affichage_email . '; background-color: #f8faf7;">
            <input type="hidden" name="csrf_token" value="' . $jeton_csrf . '">
            <input type="hidden" name="champ_cible" value="email">
            <input type="email" name="nouvel_email" value="' . e($valeur('nouvel_email')) . '" placeholder="Nouvelle adresse e-mail"
                   class="form-control form-control-sm mb-2">
            <input type="password" name="mdp_actuel_email" placeholder="Mot de passe actuel"
                   class="form-control form-control-sm mb-2">
            <button type="submit" class="btn btn-gachi btn-sm w-100 fw-semibold">Enregistrer</button>
        </form>';

        $affichage_mot_de_passe = ($champ_actif === 'mdp') ? 'block' : 'none';
        echo '
        <div onclick="var element = document.getElementById(\'zone_mdp\'); if (element) { element.style.display = (element.style.display === \'none\') ? \'block\' : \'none\'; }"
             class="d-flex align-items-center justify-content-between py-2 px-3" style="cursor: pointer;">
            <div>
                <div class="fw-semibold small" style="color: #1a1f1b;">Mot de passe</div>
                <div class="text-muted small">******</div>
            </div>
            <span class="text-muted fs-5">›</span>
        </div>
        <form id="zone_mdp" method="post" action="index.php?module=profil&action=editer"
              class="py-2 px-3" style="display: ' . $affichage_mot_de_passe . '; background-color: #f8faf7;">
            <input type="hidden" name="csrf_token" value="' . $jeton_csrf . '">
            <input type="hidden" name="champ_cible" value="mdp">
            <input type="password" name="mdp_actuel_mdp" placeholder="Mot de passe actuel"
                   class="form-control form-control-sm mb-2">
            <input type="password" name="nouveau_mdp" placeholder="Nouveau mot de passe"
                   class="form-control form-control-sm mb-2">
            <button type="submit" class="btn btn-gachi btn-sm w-100 fw-semibold">Enregistrer</button>
        </form>';

        echo '</div>';
        echo $this->fermer_cadre_mobile();
    }

    public function afficher(array $utilisateur, array $stats, string $message_succes = ''): void
    {
        $nom = (string) ($utilisateur['nom_affiche'] ?? 'Utilisateur');
        $role_libelle = (string) ($utilisateur['role_libelle'] ?? 'Habitant');
        $email = (string) ($utilisateur['email'] ?? '');
        $role_session = (string) ($_SESSION['role'] ?? 'habitant');
        $est_commercant = ($role_session === 'commercant');
        $jeton_csrf = e((string) ($_SESSION['csrf_token'] ?? ''));

        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="mb-2 flex-shrink-0">
            <img src="assets/logo-0gachi.png" alt="0Gachi" class="img-fluid" style="max-width: 150px; mix-blend-mode: multiply;">
        </div>
        <h1 class="h4 fw-bold mb-3 flex-shrink-0" style="color: #1a1f1b;">Mon profil</h1>';

        if ($message_succes !== '') {
            echo '<div class="alert alert-success py-2 px-3 small mb-2 flex-shrink-0">' . e($message_succes) . '</div>';
        }

        if ($est_commercant) {
            $ventes = (int) ($stats['ventes'] ?? 0);
            $note = (string) ($stats['note'] ?? '—');

            echo '
            <div class="card border-0 rounded-4 p-3 mb-3 flex-shrink-0">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px; background-color: #dce7d8;">
                        ' . $this->icone_boutique() . '
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold" style="color: #1a1f1b;">' . e($nom) . '</div>
                        <span class="badge bg-gachi rounded-pill my-1">' . e($role_libelle) . '</span>
                        <div class="text-muted small text-truncate">' . e($email) . '</div>
                    </div>
                </div>
                <a href="index.php?module=profil&action=editer&champ=commerce" class="btn btn-outline-blanc btn-sm w-100 fw-semibold rounded-3 py-2">
                    Modifier mon commerce
                </a>
            </div>

            <div class="row g-2 mb-3 flex-shrink-0">
                <div class="col-6">
                    <div class="card border-0 rounded-4 py-3 px-2 text-center">
                        <div class="fs-4 fw-bold text-gachi">' . $ventes . '</div>
                        <div class="text-muted small">Ventes</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 rounded-4 py-3 px-2 text-center">
                        <div class="fs-4 fw-bold text-gachi">' . e($note) . '</div>
                        <div class="text-muted small">Note moyenne</div>
                    </div>
                </div>
            </div>

            <h2 class="h6 fw-bold mb-2 flex-shrink-0" style="color: #1a1f1b;">Mon commerce</h2>
            <div class="card border-0 rounded-4 overflow-hidden mb-3 flex-shrink-0">
                <a href="index.php?module=profil&action=partager_commerce"
                   class="d-flex align-items-center justify-content-between text-decoration-none py-2 px-3 border-bottom"
                   style="min-height: 44px;">
                    <div class="fw-semibold small" style="color: #1a1f1b;">Partager mon commerce</div>
                    <span class="text-muted fs-5">›</span>
                </a>
                <div onclick="var capsule = this.querySelector(\'.visibilite-pill\'); var rond = capsule.querySelector(\'.visibilite-rond\'); var actif = capsule.dataset.actif === \'1\'; capsule.dataset.actif = actif ? \'0\' : \'1\'; capsule.style.backgroundColor = actif ? \'#c8d1c6\' : \'#4d7743\'; rond.style.transform = actif ? \'translateX(0px)\' : \'translateX(16px)\';"
                     class="d-flex align-items-center justify-content-between py-2 px-3"
                     style="min-height: 44px; cursor: pointer;">
                    <div class="fw-semibold small" style="color: #1a1f1b;">Visibilité du commerce</div>
                    <div class="visibilite-pill d-flex align-items-center rounded-pill p-1"
                         data-actif="1"
                         style="width: 42px; height: 24px; background-color: #4d7743; transition: background-color 0.2s ease;">
                        <div class="visibilite-rond bg-white rounded-circle"
                             style="width: 18px; height: 18px; transform: translateX(16px); transition: transform 0.2s ease;"></div>
                    </div>
                </div>
            </div>';
        } else {
            $achats = (int) ($stats['achats'] ?? 0);
            $economises = (float) ($stats['economises'] ?? 0);
            $economises_texte = (fmod($economises, 1.0) === 0.0)
                ? number_format($economises, 0, ',', ' ') . ' €'
                : number_format($economises, 2, ',', ' ') . ' €';

            echo '
            <div class="card border-0 rounded-4 p-3 mb-3 flex-shrink-0">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-gachi"
                         style="width: 72px; height: 72px;
                                background-color: var(--c-brand-soft);
                                font-size: 24px;">
                        ' . e($this->initiales($nom)) . '
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold" style="color: #1a1f1b;">' . e($nom) . '</div>
                        <span class="badge bg-gachi rounded-pill my-1">' . e($role_libelle) . '</span>
                        <div class="text-muted small text-truncate">' . e($email) . '</div>
                    </div>
                </div>
                <a href="index.php?module=profil&action=editer" class="btn btn-outline-blanc btn-sm w-100 fw-semibold rounded-3 py-2">
                    Modifier mon profil
                </a>
            </div>

            <div class="row g-2 mb-3 flex-shrink-0">
                <div class="col-6">
                    <div class="card border-0 rounded-4 py-3 px-2 text-center">
                        <div class="fs-4 fw-bold text-gachi">' . $achats . '</div>
                        <div class="text-muted small">Achats</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 rounded-4 py-3 px-2 text-center">
                        <div class="fs-4 fw-bold text-gachi">' . e($economises_texte) . '</div>
                        <div class="text-muted small">Économisés</div>
                    </div>
                </div>
            </div>

            <h2 class="h6 fw-bold mb-2 flex-shrink-0" style="color: #1a1f1b;">Mes préférences</h2>
            <div class="card border-0 rounded-4 overflow-hidden mb-3 flex-shrink-0">
                <div onclick="var capsule = this.querySelector(\'.notif-pill\'); var rond = capsule.querySelector(\'.notif-rond\'); var lien_pref = document.getElementById(\'lien_preferences_notifications\'); var actif = capsule.dataset.actif === \'1\'; var prochain_actif = !actif; capsule.dataset.actif = prochain_actif ? \'1\' : \'0\'; capsule.style.backgroundColor = prochain_actif ? \'#4d7743\' : \'#c8d1c6\'; rond.style.transform = prochain_actif ? \'translateX(16px)\' : \'translateX(0px)\'; if (lien_pref) { lien_pref.style.opacity = prochain_actif ? \'1\' : \'0.45\'; lien_pref.style.pointerEvents = prochain_actif ? \'auto\' : \'none\'; }"
                     class="d-flex align-items-center justify-content-between py-2 px-3 border-bottom"
                     style="min-height: 44px; cursor: pointer;">
                    <div class="fw-semibold small" style="color: #1a1f1b;">Notifications</div>
                    <div class="notif-pill d-flex align-items-center rounded-pill p-1"
                         data-actif="1"
                         style="width: 42px; height: 24px; background-color: #4d7743; transition: background-color 0.2s ease;">
                        <div class="notif-rond bg-white rounded-circle"
                             style="width: 18px; height: 18px; transform: translateX(16px); transition: transform 0.2s ease;"></div>
                    </div>
                </div>
                <a id="lien_preferences_notifications"
                   href="index.php?module=profil&action=preferences_notifications"
                   class="d-flex align-items-center justify-content-between text-decoration-none py-2 px-3"
                   style="min-height: 44px; transition: opacity 0.2s ease;">
                    <div class="fw-semibold small" style="color: #1a1f1b;">Préférences de notifications</div>
                    <span class="text-muted fs-5">›</span>
                </a>
            </div>';
        }

        echo '<h2 class="h6 fw-bold mb-2 flex-shrink-0" style="color: #1a1f1b;">Mon compte</h2>';

        if ($est_commercant) {
            echo '
            <div class="card border-0 rounded-4 overflow-hidden mb-3 flex-shrink-0">
                <a href="index.php?module=profil&action=avis_clients"
                   class="d-flex align-items-center justify-content-between text-decoration-none py-2 px-3 border-bottom"
                   style="min-height: 44px;">
                    <div class="fw-semibold small" style="color: #1a1f1b;">Avis clients</div>
                    <span class="text-muted fs-5">›</span>
                </a>
                <a href="index.php?module=profil&action=aide_contact"
                   class="d-flex align-items-center justify-content-between text-decoration-none py-2 px-3"
                   style="min-height: 44px;">
                    <div class="fw-semibold small" style="color: #1a1f1b;">Aide et contact</div>
                    <span class="text-muted fs-5">›</span>
                </a>
            </div>';
        } else {
            echo '
            <div class="card border-0 rounded-4 overflow-hidden mb-3 flex-shrink-0">
                <a href="index.php?module=profil&action=mes_avis"
                   class="d-flex align-items-center justify-content-between text-decoration-none py-2 px-3 border-bottom"
                   style="min-height: 44px;">
                    <div class="fw-semibold small" style="color: #1a1f1b;">Mes avis</div>
                    <span class="text-muted fs-5">›</span>
                </a>
                <a href="index.php?module=profil&action=aide_contact"
                   class="d-flex align-items-center justify-content-between text-decoration-none py-2 px-3"
                   style="min-height: 44px;">
                    <div class="fw-semibold small" style="color: #1a1f1b;">Aide et contact</div>
                    <span class="text-muted fs-5">›</span>
                </a>
            </div>';
        }

        echo '
        <form method="post" action="index.php?module=connexion&action=deconnexion" class="mt-auto flex-shrink-0">
            <input type="hidden" name="csrf_token" value="' . $jeton_csrf . '">
            <button type="submit" class="btn-deconnexion">
            <svg width="20" height="20"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
        
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <path d="M16 17l5-5-5-5"></path>
                <path d="M21 12H9"></path>
        
            </svg>
            Se déconnecter
            </button>
        </form>';

        echo $this->fermer_cadre_mobile();
    }
}