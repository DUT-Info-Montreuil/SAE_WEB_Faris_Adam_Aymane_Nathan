<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/vue_profil.php';
require_once __DIR__ . '/modele_profil.php';

class Cont_profil
{
    private Vue_profil $vue;
    private Modele_profil $modele;

    public function __construct()
    {
        $this->vue = new Vue_profil();
        $this->modele = new Modele_profil();
    }

    private function jetonValide(): bool
    {
        $jeton_post = (string) ($_POST['csrf_token'] ?? '');
        $jeton_session = (string) ($_SESSION['csrf_token'] ?? '');

        if ($jeton_post === '' || $jeton_session === '') {
            return false;
        }

        return hash_equals($jeton_session, $jeton_post);
    }

    public function voir(): void
    {
        if (!isset($_SESSION['login'], $_SESSION['id'], $_SESSION['role'])) {
            header('Location: index.php?module=connexion&action=connexion');
            exit;
        }

        $role = (string) $_SESSION['role'];
        $utilisateur = $this->modele->getInfosUtilisateur($_SESSION['id'], $role);
        if (!$utilisateur) {
            $utilisateur = [
                'nom_affiche'  => (string) ($_SESSION['nom'] ?? 'Utilisateur'),
                'role_libelle' => ucfirst($role),
                'email'        => (string) $_SESSION['login'],
                'allergenes'   => ''
            ];
        }

        $stats = ['achats' => 0, 'economises' => 0, 'ventes' => 0, 'note' => '—'];
        if ($role === 'habitant') {
            $stats = array_merge($stats, $this->modele->getStatsAchats($_SESSION['id']));
        } elseif ($role === 'commercant') {
            $stats = array_merge($stats, $this->modele->getStatsCommercant($_SESSION['id']));
        }

        $message_succes = '';
        $code_maj = (string) ($_GET['maj'] ?? '');
        if ($code_maj === 'ok') {
            $message_succes = 'Profil mis à jour.';
        } elseif ($code_maj === 'notif') {
            $message_succes = 'Préférences de notifications enregistrées.';
        }

        $this->vue->afficher($utilisateur, $stats, $message_succes);
    }

    public function editer(): void
    {
        if (!isset($_SESSION['login'], $_SESSION['id'], $_SESSION['role'])) {
            header('Location: index.php?module=connexion&action=connexion');
            exit;
        }

        $role = (string) $_SESSION['role'];
        $utilisateur = $this->modele->getInfosUtilisateur($_SESSION['id'], $role);
        if (!$utilisateur) {
            header('Location: index.php?module=profil&action=voir');
            exit;
        }

        $valeurs = [
            'prenom'       => (string) ($utilisateur['prenom'] ?? ''),
            'nom'          => (string) ($utilisateur['nom'] ?? ''),
            'nom_commerce' => (string) ($utilisateur['nom_commerce'] ?? ''),
            'adresse'      => (string) ($utilisateur['adresse'] ?? ''),
            'nouvel_email' => ''
        ];

        $champ_actif = trim((string) ($_GET['champ'] ?? ''));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->jetonValide()) {
                http_response_code(403);
                $this->vue->form_editer($utilisateur, $valeurs, "Erreur de sécurité, réessayez.", '');
                return;
            }

            $champ = static fn(string $nom_champ): string => trim((string) ($_POST[$nom_champ] ?? ''));

            $action_champ = $champ('champ_cible');
            $champ_actif = $action_champ;

            if ($action_champ === 'prenom' && $role === 'habitant') {
                $prenom = $champ('prenom');
                $nom_actuel = (string) ($utilisateur['nom'] ?? '');
                $valeurs['prenom'] = $prenom;

                if ($prenom === '') {
                    $this->vue->form_editer($utilisateur, $valeurs, "Le prénom ne peut pas être vide.", 'prenom');
                    return;
                }

                $this->modele->mettreAJourIdentiteHabitant($_SESSION['id'], $prenom, $nom_actuel);
                $_SESSION['nom'] = trim($prenom . ' ' . $nom_actuel);
                header('Location: index.php?module=profil&action=voir&maj=ok');
                exit;
            }

            if ($action_champ === 'nom' && $role === 'habitant') {
                $nom = $champ('nom');
                $prenom_actuel = (string) ($utilisateur['prenom'] ?? '');
                $valeurs['nom'] = $nom;

                if ($nom === '') {
                    $this->vue->form_editer($utilisateur, $valeurs, "Le nom ne peut pas être vide.", 'nom');
                    return;
                }

                $this->modele->mettreAJourIdentiteHabitant($_SESSION['id'], $prenom_actuel, $nom);
                $_SESSION['nom'] = trim($prenom_actuel . ' ' . $nom);
                header('Location: index.php?module=profil&action=voir&maj=ok');
                exit;
            }

            if ($action_champ === 'commerce' && $role === 'commercant') {
                $nom_commerce = $champ('nom_commerce');
                $adresse = $champ('adresse');
                $valeurs['nom_commerce'] = $nom_commerce;
                $valeurs['adresse'] = $adresse;

                if ($nom_commerce === '' || $adresse === '') {
                    $this->vue->form_editer($utilisateur, $valeurs, "Le nom du commerce et l'adresse sont obligatoires.", 'commerce');
                    return;
                }

                $this->modele->mettreAJourCommerce($_SESSION['id'], $nom_commerce, $adresse);
                $_SESSION['nom'] = $nom_commerce;
                header('Location: index.php?module=profil&action=voir&maj=ok');
                exit;
            }

            if ($action_champ === 'email') {
                $nouvel_email = $champ('nouvel_email');
                $mdp_actuel = (string) ($_POST['mdp_actuel_email'] ?? '');
                $valeurs['nouvel_email'] = $nouvel_email;

                if ($nouvel_email === '' || $mdp_actuel === '') {
                    $this->vue->form_editer($utilisateur, $valeurs, "Veuillez renseigner la nouvelle adresse e-mail et votre mot de passe actuel.", 'email');
                    return;
                }

                if (!filter_var($nouvel_email, FILTER_VALIDATE_EMAIL)) {
                    $this->vue->form_editer($utilisateur, $valeurs, "La nouvelle adresse e-mail est invalide.", 'email');
                    return;
                }

                if (!password_verify($mdp_actuel, (string) $utilisateur['mot_de_passe_hash'])) {
                    $this->vue->form_editer($utilisateur, $valeurs, "Mot de passe actuel incorrect.", 'email');
                    return;
                }

                if (strcasecmp($nouvel_email, (string) $utilisateur['email']) === 0) {
                    $this->vue->form_editer($utilisateur, $valeurs, "La nouvelle adresse e-mail doit être différente de l'actuelle.", 'email');
                    return;
                }

                if ($this->modele->emailDejaPrisParAutre($nouvel_email, $_SESSION['id'], $role)) {
                    $this->vue->form_editer($utilisateur, $valeurs, "Cette adresse e-mail est déjà utilisée.", 'email');
                    return;
                }

                $this->modele->mettreAJourEmail($_SESSION['id'], $role, $nouvel_email);
                $_SESSION['login'] = $nouvel_email;
                header('Location: index.php?module=profil&action=voir&maj=ok');
                exit;
            }

            if ($action_champ === 'mdp') {
                $mdp_actuel = (string) ($_POST['mdp_actuel_mdp'] ?? '');
                $nouveau_mdp = (string) ($_POST['nouveau_mdp'] ?? '');

                if ($mdp_actuel === '' || $nouveau_mdp === '') {
                    $this->vue->form_editer($utilisateur, $valeurs, "Veuillez renseigner votre mot de passe actuel et le nouveau mot de passe.", 'mdp');
                    return;
                }

                if (!password_verify($mdp_actuel, (string) $utilisateur['mot_de_passe_hash'])) {
                    $this->vue->form_editer($utilisateur, $valeurs, "Mot de passe actuel incorrect.", 'mdp');
                    return;
                }

                if (strlen($nouveau_mdp) < 8) {
                    $this->vue->form_editer($utilisateur, $valeurs, "Le nouveau mot de passe doit faire au moins 8 caractères.", 'mdp');
                    return;
                }

                if (password_verify($nouveau_mdp, (string) $utilisateur['mot_de_passe_hash'])) {
                    $this->vue->form_editer($utilisateur, $valeurs, "Le nouveau mot de passe doit être différent de l'actuel.", 'mdp');
                    return;
                }

                $this->modele->mettreAJourMotDePasse($_SESSION['id'], $role, $nouveau_mdp);
                header('Location: index.php?module=profil&action=voir&maj=ok');
                exit;
            }

            $this->vue->form_editer($utilisateur, $valeurs, "Sélectionnez un champ à modifier.", $champ_actif);
            return;
        }

        $this->vue->form_editer($utilisateur, $valeurs, '', $champ_actif);
    }

    public function preferences_notifications(): void
    {
        if (!isset($_SESSION['login'], $_SESSION['id'], $_SESSION['role'])) {
            header('Location: index.php?module=connexion&action=connexion');
            exit;
        }

        $jours_autorises = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];

        if (!isset($_SESSION['preferences_notifications']) || !is_array($_SESSION['preferences_notifications'])) {
            $_SESSION['preferences_notifications'] = [
                'email' => true,
                'push'  => true,
                'jours' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi']
            ];
        }

        $message_erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->jetonValide()) {
                http_response_code(403);
                $message_erreur = "Erreur de sécurité, réessayez.";
            } else {
                $email_actif = isset($_POST['email_actif']) && $_POST['email_actif'] === '1';
                $push_actif = isset($_POST['push_actif']) && $_POST['push_actif'] === '1';
                $jours_post = (isset($_POST['jours_rappel']) && is_array($_POST['jours_rappel'])) ? $_POST['jours_rappel'] : [];

                $jours_selectionnes = [];
                foreach ($jours_post as $jour) {
                    $jour_nettoye = trim((string) $jour);
                    if (in_array($jour_nettoye, $jours_autorises, true) && !in_array($jour_nettoye, $jours_selectionnes, true)) {
                        $jours_selectionnes[] = $jour_nettoye;
                    }
                }

                $_SESSION['preferences_notifications'] = [
                    'email' => $email_actif,
                    'push'  => $push_actif,
                    'jours' => $jours_selectionnes
                ];

                header('Location: index.php?module=profil&action=voir&maj=notif');
                exit;
            }
        }

        $preferences = $_SESSION['preferences_notifications'];
        $this->vue->preferences_notifications($preferences, '', $message_erreur);
    }

    public function mes_avis(): void
    {
        if (!isset($_SESSION['login'], $_SESSION['id'], $_SESSION['role'])) {
            header('Location: index.php?module=connexion&action=connexion');
            exit;
        }

        $this->vue->mes_avis([]);
    }

    public function aide_contact(): void
    {
        if (!isset($_SESSION['login'], $_SESSION['id'], $_SESSION['role'])) {
            header('Location: index.php?module=connexion&action=connexion');
            exit;
        }

        $role = (string) $_SESSION['role'];
        $this->vue->aide_contact($role);
    }

    public function partager_commerce(): void
    {
        if (!isset($_SESSION['login'], $_SESSION['id'], $_SESSION['role'])) {
            header('Location: index.php?module=connexion&action=connexion');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== 'commercant') {
            header('Location: index.php?module=profil&action=voir');
            exit;
        }

        $utilisateur = $this->modele->getInfosUtilisateur($_SESSION['id'], 'commercant');
        $nom_commerce = is_array($utilisateur) ? (string) ($utilisateur['nom_affiche'] ?? 'Mon commerce') : 'Mon commerce';
        $adresse = is_array($utilisateur) ? (string) ($utilisateur['adresse'] ?? '') : '';

        $this->vue->partager_commerce($nom_commerce, $adresse);
    }

    public function avis_clients(): void
    {
        if (!isset($_SESSION['login'], $_SESSION['id'], $_SESSION['role'])) {
            header('Location: index.php?module=connexion&action=connexion');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== 'commercant') {
            header('Location: index.php?module=profil&action=voir');
            exit;
        }

        $this->vue->avis_clients([]);
    }

    public function print_content(): string
    {
        return $this->vue->close_buffer();
    }
}