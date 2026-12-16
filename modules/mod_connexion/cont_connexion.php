<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/vue_connexion.php';
require_once __DIR__ . '/modele_connexion.php';

class Cont_connexion
{
    private Modele_connexion $modele;
    private Vue_connexion $vue;

    public function __construct()
    {
        $this->modele = new Modele_connexion();
        $this->vue = new Vue_connexion();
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

    /**
     * @param array<string, mixed> $u
     */
    private function ouvrirSession(array $u, string $email): never
    {
        session_regenerate_id(true);
        $_SESSION['login'] = $email;
        $_SESSION['id'] = $u['id'];
        $_SESSION['nom'] = $u['nom'];
        $_SESSION['role'] = $u['role'];

        if ($u['role'] === 'admin') {
            header('Location: index.php?module=admin&action=commerces');
        } else {
            header('Location: index.php?module=offre&action=liste');
        }
        exit;
    }

    private function determinerProfilConnexion(): string
    {
        $profil = (string) ($_POST['profil'] ?? $_GET['profil'] ?? '');

        if ($profil === 'commercant' || $profil === 'admin') {
            return $profil;
        }

        return 'habitant';
    }

    public function ecran_accueil(): void
    {
        if (isset($_SESSION['login'])) {
            header('Location: index.php?module=offre&action=liste');
            exit;
        }

        $this->vue->ecran_accueil();
    }

    public function form_connexion(): void
    {
        if (isset($_SESSION['login'])) {
            $this->vue->deja_connecte((string) ($_SESSION['nom'] ?? ''));
            return;
        }

        $profil_attendu = $this->determinerProfilConnexion();
        $_GET['profil'] = $profil_attendu;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->jetonValide()) {
                http_response_code(403);
                $this->vue->message("Erreur de sécurité, réessayez.");
                $this->vue->form_connexion();
                return;
            }

            $email = trim((string) ($_POST['email'] ?? ''));
            $mdp = (string) ($_POST['mdp'] ?? '');

            if ($email === '' || $mdp === '') {
                $this->vue->message("Veuillez remplir tous les champs.");
                $this->vue->form_connexion($email);
                return;
            }

            $res = $this->modele->verifierConnexion($email, $mdp);

            if (is_array($res)) {
                $role_trouve = (string) ($res['role'] ?? '');

                if ($role_trouve !== 'admin' && $role_trouve !== $profil_attendu) {
                    $libelles = ['commercant' => 'commerçant', 'habitant' => 'habitant', 'admin' => 'administrateur'];
                    $libelle_profil = $libelles[$profil_attendu] ?? 'habitant';
                    $this->vue->message("Aucun compte " . $libelle_profil . " n'est associé à cet email.");
                    $this->vue->form_connexion($email);
                    return;
                }

                $this->ouvrirSession($res, $email);
            }

            $messages = [
                'attente'   => "Votre compte commerçant est en attente de validation par un administrateur.",
                'refuse'    => "Votre inscription de commerçant a été refusée.",
                'suspendu'  => "Ce compte est suspendu.",
                'incorrect' => "Identifiants incorrects."
            ];

            $texte_message = $messages[$res] ?? "Identifiants incorrects.";
            $this->vue->message($texte_message);
            $this->vue->form_connexion($email);
            return;
        }

        $this->vue->form_connexion();
    }

    public function form_inscription(): void
    {
        if (isset($_SESSION['login'])) {
            $this->vue->deja_connecte((string) ($_SESSION['nom'] ?? ''));
            return;
        }

        $type = (isset($_GET['type']) && $_GET['type'] === 'commercant') ? 'commercant' : 'habitant';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->jetonValide()) {
                http_response_code(403);
                $this->vue->message("Erreur de sécurité, réessayez.");
                $this->vue->form_inscription($type);
                return;
            }

            $champ = static fn(string $n): string => trim((string) ($_POST[$n] ?? ''));

            $email = $champ('email');
            $mdp = (string) ($_POST['mdp'] ?? '');

            if ($type === 'commercant') {
                $a = $champ('nom_commerce');
                $b = $champ('adresse');
                $valeurs = [
                    'nom_commerce' => $a,
                    'adresse'      => $b,
                    'email'        => $email
                ];
            } else {
                $a = $champ('prenom');
                $b = $champ('nom');
                $allergenes_select = $champ('allergenes_select');
                $allergenes_autre = $champ('allergenes_autre');
                $valeurs = [
                    'prenom'            => $a,
                    'nom'               => $b,
                    'email'             => $email,
                    'allergenes_select' => $allergenes_select,
                    'allergenes_autre'  => $allergenes_autre
                ];
            }

            $erreur = null;

            if ($a === '' || $b === '' || $email === '' || $mdp === '') {
                $erreur = "Veuillez remplir tous les champs.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = "Adresse email invalide.";
            } elseif (strlen($mdp) < 8) {
                $erreur = "Le mot de passe doit faire au moins 8 caractères.";
            } elseif ($this->modele->emailExiste($email)) {
                $erreur = "Un compte existe déjà avec cet email.";
            }

            if ($erreur !== null) {
                $this->vue->message($erreur);
                $this->vue->form_inscription($type, $valeurs);
                return;
            }

            if ($type === 'commercant') {
                $this->modele->ajouterCommercant($a, $b, $email, $mdp);
                $this->vue->message(
                    "Inscription enregistrée. Un administrateur doit valider votre commerce avant votre première connexion.",
                    'success'
                );
                $_GET['profil'] = 'commercant';
                $this->vue->form_connexion($email);
                return;
            }

            $allergenes_final = '';
            if ($allergenes_select === 'Autres') {
                $allergenes_final = $allergenes_autre;
            } elseif ($allergenes_select !== '' && $allergenes_select !== 'Aucun') {
                $allergenes_final = $allergenes_select;
            }

            $this->modele->ajouterHabitant($b, $a, $email, $mdp, $allergenes_final);
            $this->vue->message("Compte créé. Vous pouvez vous connecter.", 'success');
            $_GET['profil'] = 'habitant';
            $this->vue->form_connexion($email);
            return;
        }

        $this->vue->form_inscription($type);
    }

    public function deconnexion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->jetonValide()) {
            session_destroy();
            header('Location: index.php');
            exit;
        }

        $this->vue->message("Utilisez le bouton Déconnexion.");
    }

    public function print_content(): string
    {
        return $this->vue->close_buffer();
    }
}