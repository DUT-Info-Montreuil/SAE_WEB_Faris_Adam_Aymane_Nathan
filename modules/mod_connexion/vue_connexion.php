<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('./vue_generique.php');

class Vue_connexion extends Vue_Generique {
    public function __construct() {
        parent::__construct();
    }

    private function jeton() {
        return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
    }

    private function champ($label, $nom, $type = 'text', $valeur = '') {
        return '
            <div class="mb-3">
                <label class="form-label" for="' . $nom . '">' . $label . '</label>
                <input class="form-control" type="' . $type . '" id="' . $nom . '" name="' . $nom . '"
                       value="' . e($valeur) . '" required>
            </div>';
    }

    public function form_connexion($email = '') {
        echo '
        <div class="row justify-content-center"><div class="col-md-6 col-lg-5">
        <h2 class="h3 mb-3">Connexion</h2>
        <form method="post" action="index.php?module=connexion&action=connexion">'
            . $this->jeton()
            . $this->champ('Email', 'email', 'email', $email)
            . $this->champ('Mot de passe', 'mdp', 'password')
            . '<button type="submit" class="btn btn-success">Se connecter</button>
        </form>
        <p class="mt-3 small">Pas de compte ?
            <a href="index.php?module=connexion&action=inscription&type=habitant">Inscription habitant</a> ·
            <a href="index.php?module=connexion&action=inscription&type=commercant">Inscription commerçant</a>
        </p></div></div>';
    }

    public function form_inscription($type, $valeurs = []) {
        $v = function ($cle) use ($valeurs) { return isset($valeurs[$cle]) ? $valeurs[$cle] : ''; };
        $titre = ($type === 'commercant') ? 'Inscription commerçant' : 'Inscription habitant';

        echo '
        <div class="row justify-content-center"><div class="col-md-6 col-lg-5">
        <h2 class="h3 mb-3">' . $titre . '</h2>
        <form method="post" action="index.php?module=connexion&action=inscription&type=' . e($type) . '">'
            . $this->jeton();
        if ($type === 'commercant') {
            echo $this->champ('Nom du commerce', 'nom_commerce', 'text', $v('nom_commerce'))
               . $this->champ('Adresse', 'adresse', 'text', $v('adresse'));
        } else {
            echo $this->champ('Prénom', 'prenom', 'text', $v('prenom'))
               . $this->champ('Nom', 'nom', 'text', $v('nom'));
        }
        echo $this->champ('Email', 'email', 'email', $v('email'))
           . $this->champ('Mot de passe (8 caractères minimum)', 'mdp', 'password')
           . '<button type="submit" class="btn btn-success">Créer mon compte</button>
        </form>
        <p class="mt-3 small"><a href="index.php?module=connexion&action=connexion">J\'ai déjà un compte</a></p>
        </div></div>';
    }

    public function message($texte, $type = 'danger') {
        echo '<div class="alert alert-' . e($type) . '">' . e($texte) . '</div>';
    }

    public function deja_connecte($nom) {
        echo '<p>Vous êtes déjà connecté : <b>' . e($nom) . '</b>.</p>
              <a href="index.php?module=connexion&action=deconnexion">Se déconnecter</a>';
    }
}
?>
