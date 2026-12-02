<?php
if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once('vue_connexion.php');
require_once('modele_connexion.php');

class Cont_connexion {
    private $modele;
    private $vue;

    public function __construct() {
        $this->modele = new Modele_connexion();
        $this->vue = new Vue_connexion();
    }

    private function jetonValide() {
        $jeton_post = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        $jeton_session = isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : '';

        if (empty($jeton_post) || empty($jeton_session)) {
            return false;
        }

        return hash_equals($jeton_session, $jeton_post);
    }

    private function ouvrirSession($u, $email) {
        session_regenerate_id(true);
        $_SESSION['login'] = $email;
        $_SESSION['id'] = $u['id'];
        $_SESSION['nom'] = $u['nom'];
        $_SESSION['role'] = $u['role'];

        header('Location: index.php?module=offre&action=liste');
        exit;
    }

    private function determinerProfilConnexion() {
        if (isset($_POST['profil']) && $_POST['profil'] === 'commercant') {
            return 'commercant';
        }

        if (isset($_GET['profil']) && $_GET['profil'] === 'commercant') {
            return 'commercant';
        }

        return 'habitant';
    }

    public function ecran_accueil() {
        if (isset($_SESSION['login'])) {
            header('Location: index.php?module=offre&action=liste');
            exit;
        }

        $this->vue->ecran_accueil();
    }

    public function form_connexion() {
        if (isset($_SESSION['login'])) {
            $this->vue->deja_connecte($_SESSION['nom']);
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

            $email_brut = isset($_POST['email']) ? $_POST['email'] : '';
            $email = trim($email_brut);
            $mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

            if ($email === '' || $mdp === '') {
                $this->vue->message("Veuillez remplir tous les champs.");
                $this->vue->form_connexion($email);
                return;
            }

            $res = $this->modele->verifierConnexion($email, $mdp);

            if (is_array($res)) {
                $role_trouve = isset($res['role']) ? $res['role'] : '';

                if ($role_trouve !== 'admin' && $role_trouve !== $profil_attendu) {
                    $libelle_profil = ($profil_attendu === 'commercant') ? 'commerçant' : 'habitant';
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

            $texte_message = isset($messages[$res]) ? $messages[$res] : "Identifiants incorrects.";
            $this->vue->message($texte_message);
            $this->vue->form_connexion($email);
            return;
        }

        $this->vue->form_connexion();
    }

    public function form_inscription() {
        if (isset($_SESSION['login'])) {
            $this->vue->deja_connecte($_SESSION['nom']);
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

            $champ = function ($n) {
                return trim(isset($_POST[$n]) ? $_POST[$n] : '');
            };

            $email = $champ('email');
            $mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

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
                $allergenes = $champ('allergenes');
                $valeurs = [
                    'prenom'     => $a,
                    'nom'        => $b,
                    'email'      => $email,
                    'allergenes' => $allergenes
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

            $this->modele->ajouterHabitant($b, $a, $email, $mdp);
            $this->vue->message("Compte créé. Vous pouvez vous connecter.", 'success');
            $_GET['profil'] = 'habitant';
            $this->vue->form_connexion($email);
            return;
        }

        $this->vue->form_inscription($type);
    }

    public function deconnexion() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->jetonValide()) {
            session_destroy();
            header('Location: index.php');
            exit;
        }

        $this->vue->message("Utilisez le bouton Déconnexion.");
    }

    public function print_content() {
        return $this->vue->close_buffer();
    }
}