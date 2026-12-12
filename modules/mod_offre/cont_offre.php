<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('vue_offre.php');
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
        $this->vue->detail($offre);
    }

    public function print_content() {
        return $this->vue->close_buffer();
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


        if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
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

   
    private function valider($v) {
        if ($v['nom_produit'] === '' || strlen($v['nom_produit']) > 100) {
            return "Le nom du panier est obligatoire (100 caractères maximum).";
        }
        if (strlen($v['description']) > 500) {
            return "La description est trop longue (500 caractères maximum).";
        }
        if (!is_numeric($v['prix']) || $v['prix'] < 0 || $v['prix'] > 1000) {
            return "Le prix doit être un nombre entre 0 et 1000 €.";
        }
        if (filter_var($v['quantite'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999]]) === false) {
            return "La quantité doit être un entier entre 1 et 999.";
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
