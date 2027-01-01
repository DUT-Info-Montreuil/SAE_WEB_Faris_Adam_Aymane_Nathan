<?php

use mod_favori\Modele_favori;

if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('vue_offre.php');
require_once __DIR__ . '/../mod_favori/modele_favori.php';
require_once('modele_offre.php');

class Cont_offre {
    private $vue;
    private $modele;

    public function __construct() {
        $this->vue = new Vue_offre();
        $this->modele = new Modele_offre();
    }

    public function liste() {
        $motCle = filter_input(INPUT_GET, 'recherche');
        $motCle = is_string($motCle) ? trim($motCle) : '';

        $categorie = filter_input(INPUT_GET, 'categorie');
        $categorie = is_string($categorie) ? trim($categorie) : '';

        $offres = $this->modele->getOffresDisponibles($motCle, $categorie);
        $categories = $this->modele->getCategoriesDisponibles();

        $this->vue->liste($offres, $motCle, $categories, $categorie);
    }

    public function detail() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null) {
            http_response_code(400);
            $this->vue->message("Identifiant invalide.");
            return;
        }

        $offre = $this->modele->getOffreById($id);
        if (!$offre) {
            http_response_code(404);
            $this->vue->message("Offre introuvable.");
            return;
        }

        $estFavori = false;
        if (isset($_SESSION['role'], $_SESSION['id']) && $_SESSION['role'] === 'habitant') {
            $modeleFavori = new Modele_favori();
            $estFavori = $modeleFavori->estFavori((int) $_SESSION['id'], (int) $offre['id_commercant']);
        }

        $this->vue->detail($offre, $estFavori);
    }

    public function print_content() {
        return $this->vue->close_buffer();
    }

    private function estCommercant() {
        return isset($_SESSION['login'], $_SESSION['id'])
            && isset($_SESSION['role']) && $_SESSION['role'] === 'commercant';
    }

    private function csrfValide() {
        return !empty($_POST['csrf_token']) && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    }

    public function tableau_bord() {
        if (!$this->estCommercant()) {
            http_response_code(403);
            $this->vue->message("Accès réservé aux commerçants.");
            return;
        }

        $nomCommerce = $this->modele->getNomCommerce($_SESSION['id']);
        $nbOffresActives = $this->modele->compterOffresActives($_SESSION['id']);

        $this->vue->tableau_bord($nomCommerce, $nbOffresActives);
    }

    public function publier() {
        if (!isset($_SESSION['login'])) {
            http_response_code(401);
            $this->vue->message("Vous devez être connecté pour publier une offre.");
            return;
        }
        if ($_SESSION['role'] !== 'commercant') {
            http_response_code(403);
            $this->vue->message("Seuls les commerçants peuvent publier une offre.");
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->vue->form_publier();
            return;
        }

        if (!$this->csrfValide()) {
            http_response_code(403);
            $this->vue->message("Erreur de sécurité, réessayez.");
            $this->vue->form_publier();
            return;
        }

        $champ = function ($nom) { return trim(isset($_POST[$nom]) ? (string) $_POST[$nom] : ''); };
        $v = [
            'nom_produit' => $champ('nom_produit'),
            'description' => $champ('description'),
            'prix'        => $champ('prix'),
            'quantite'    => $champ('quantite'),
            'debut'       => $champ('debut'),
            'fin'         => $champ('fin')
        ];

        $erreur = $this->valider($v);
        if ($erreur !== null) {
            http_response_code(422);
            $this->vue->message($erreur);
            $this->vue->form_publier($v);
            return;
        }

        $id = $this->modele->ajouterOffre(
            $_SESSION['id'],
            $v['nom_produit'],
            $v['description'],
            (float) $v['prix'],
            (int) $v['quantite'],
            date('Y-m-d H:i:s', strtotime($v['debut'])),
            date('Y-m-d H:i:s', strtotime($v['fin']))
        );
        header('Location: index.php?module=offre&action=detail&id=' . (int) $id);
        exit;
    }

    // Liste offre du commerçant connecté
    public function mes_offres() {
        if (!$this->estCommercant()) {
            http_response_code(403);
            $this->vue->message("Accès réservé aux commerçants.");
            return;
        }

        $offres = $this->modele->getOffresCommercant($_SESSION['id']);
        $this->vue->mes_offres($offres);
    }

    public function modifier() {
        if (!$this->estCommercant()) {
            http_response_code(403);
            $this->vue->message("Accès réservé aux commerçants.");
            return;
        }

        $methodePost = ($_SERVER['REQUEST_METHOD'] === 'POST');
        $id = filter_var(
            $methodePost ? ($_POST['id_offre'] ?? null) : ($_GET['id'] ?? null),
            FILTER_VALIDATE_INT
        );
        if ($id === false || $id === null) {
            http_response_code(400);
            $this->vue->message("Identifiant invalide.");
            return;
        }

        // L'offre doit appartenir au commerçant connecté
        $offre = $this->modele->getOffrePourCommercant($id, $_SESSION['id']);
        if (!$offre) {
            http_response_code(404);
            $this->vue->message("Offre introuvable.");
            return;
        }

        if (!$methodePost) {
            $this->vue->form_modifier([
                'id_offre'    => $offre['id_offre'],
                'nom_produit' => $offre['nom_produit'],
                'description' => $offre['description'],
                'prix'        => $offre['prix'],
                'quantite'    => $offre['quantite_disponible'],
                'debut'       => date('Y-m-d\TH:i', (int) strtotime((string) $offre['heure_debut_retrait'])),
                'fin'         => date('Y-m-d\TH:i', (int) strtotime((string) $offre['heure_limite_retrait']))
            ]);
            return;
        }

        $champ = function ($nom) { return trim(isset($_POST[$nom]) ? (string) $_POST[$nom] : ''); };
        $v = [
            'id_offre'    => $id,
            'nom_produit' => $champ('nom_produit'),
            'description' => $champ('description'),
            'prix'        => $champ('prix'),
            'quantite'    => $champ('quantite'),
            'debut'       => $champ('debut'),
            'fin'         => $champ('fin')
        ];

        if (!$this->csrfValide()) {
            http_response_code(403);
            $this->vue->form_modifier($v, "Erreur de sécurité, réessayez.");
            return;
        }

        // En modification, une quantité de 0 (offre épuisée)
        $erreur = $this->valider($v, 0);
        if ($erreur !== null) {
            http_response_code(422);
            $this->vue->form_modifier($v, $erreur);
            return;
        }

        $this->modele->modifierOffre(
            $id,
            $_SESSION['id'],
            $v['nom_produit'],
            $v['description'],
            (float) $v['prix'],
            (int) $v['quantite'],
            date('Y-m-d H:i:s', strtotime($v['debut'])),
            date('Y-m-d H:i:s', strtotime($v['fin']))
        );
        header('Location: index.php?module=offre&action=mes_offres');
        exit;
    }

    public function supprimer() {
        if (!$this->estCommercant()) {
            http_response_code(403);
            $this->vue->message("Accès réservé aux commerçants.");
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?module=offre&action=mes_offres');
            exit;
        }
        if (!$this->csrfValide()) {
            http_response_code(403);
            $this->vue->message("Erreur de sécurité, réessayez.");
            return;
        }

        $id = filter_var($_POST['id_offre'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id === null) {
            http_response_code(400);
            $this->vue->message("Identifiant invalide.");
            return;
        }

        $offre = $this->modele->getOffrePourCommercant($id, $_SESSION['id']);
        if (!$offre) {
            http_response_code(404);
            $this->vue->message("Offre introuvable.");
            return;
        }

        if ($this->modele->offreALesReservationsEnCours($id)) {
            http_response_code(409);
            $this->vue->message("Impossible de supprimer cette offre : des paniers réservés n'ont pas encore été retirés.");
            return;
        }

        $this->modele->supprimerOffre($id, $_SESSION['id']);
        header('Location: index.php?module=offre&action=mes_offres');
        exit;
    }

    private function valider($v, $quantiteMin = 1) {
        if ($v['nom_produit'] === '' || strlen($v['nom_produit']) > 100) {
            return "Le nom du panier est obligatoire (100 caractères maximum).";
        }
        if (strlen($v['description']) > 500) {
            return "La description est trop longue (500 caractères maximum).";
        }
        if (!is_numeric($v['prix']) || $v['prix'] < 0 || $v['prix'] > 1000) {
            return "Le prix doit être un nombre entre 0 et 1000 €.";
        }
        if (filter_var($v['quantite'], FILTER_VALIDATE_INT, ['options' => ['min_range' => $quantiteMin, 'max_range' => 999]]) === false) {
            return "La quantité doit être un entier entre " . $quantiteMin . " et 999.";
        }
        $debut = strtotime($v['debut']);
        $fin = strtotime($v['fin']);
        if ($debut === false || $fin === false) {
            return "Les horaires de retrait sont invalides.";
        }
        if ($fin <= $debut) {
            return "La fin du retrait doit être après son début.";
        }
        return null;
    }
}

?>