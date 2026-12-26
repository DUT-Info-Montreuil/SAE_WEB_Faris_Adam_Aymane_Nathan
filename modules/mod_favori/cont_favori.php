<?php

namespace mod_favori;

if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('vue_favori.php');
require_once('modele_favori.php');

class Cont_favori
{
    private $vue;
    private $modele;

    public function __construct()
    {
        $this->vue = new Vue_favori();
        $this->modele = new Modele_favori();
    }

    private function estHabitant()
    {
        return isset($_SESSION['login'], $_SESSION['id'])
            && isset($_SESSION['role']) && $_SESSION['role'] === 'habitant';
    }

    private function csrfValide()
    {
        return !empty($_POST['csrf_token']) && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    }

    // Écran 06 : liste des commerces favoris
    public function liste()
    {
        if (!$this->estHabitant()) {
            http_response_code(403);
            $this->vue->message("Les favoris sont réservés aux habitants connectés.");
            return;
        }

        $favoris = $this->modele->getFavoris($_SESSION['id']);
        $this->vue->liste($favoris);
    }

    // Offres d'un commerce favori
    public function offres()
    {
        if (!$this->estHabitant()) {
            http_response_code(403);
            $this->vue->message("Les favoris sont réservés aux habitants connectés.");
            return;
        }

        $idCommercant = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($idCommercant === false || $idCommercant === null) {
            http_response_code(400);
            $this->vue->message("Identifiant invalide.");
            return;
        }

        $commerce = $this->modele->getFavori($_SESSION['id'], $idCommercant);
        if (!$commerce) {
            http_response_code(404);
            $this->vue->message("Ce commerce n'est pas dans vos favoris.");
            return;
        }

        $offres = $this->modele->getOffresCommerce($idCommercant);
        $this->vue->offres($commerce, $offres);
    }

    // Ajout en POST avec jeton CSRF
    public function ajouter()
    {
        if (!$this->estHabitant()) {
            http_response_code(403);
            $this->vue->message("Les favoris sont réservés aux habitants connectés.");
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?module=favori&action=liste');
            exit;
        }
        if (!$this->csrfValide()) {
            http_response_code(403);
            $this->vue->message("Erreur de sécurité, réessayez.");
            return;
        }

        $idCommercant = filter_var($_POST['id_commercant'] ?? null, FILTER_VALIDATE_INT);
        if ($idCommercant === false || $idCommercant === null) {
            http_response_code(400);
            $this->vue->message("Identifiant invalide.");
            return;
        }

        $this->modele->ajouter($_SESSION['id'], $idCommercant);
        $this->redirigerApres();
    }

    // Retrait en POST avec jeton CSRF
    public function retirer()
    {
        if (!$this->estHabitant()) {
            http_response_code(403);
            $this->vue->message("Les favoris sont réservés aux habitants connectés.");
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?module=favori&action=liste');
            exit;
        }
        if (!$this->csrfValide()) {
            http_response_code(403);
            $this->vue->message("Erreur de sécurité, réessayez.");
            return;
        }

        $idCommercant = filter_var($_POST['id_commercant'] ?? null, FILTER_VALIDATE_INT);
        if ($idCommercant === false || $idCommercant === null) {
            http_response_code(400);
            $this->vue->message("Identifiant invalide.");
            return;
        }

        $this->modele->retirer($_SESSION['id'], $idCommercant);
        $this->redirigerApres();
    }

    // Retour à la page de l'offre si on vient d'elle, sinon à la liste des favoris
    private function redirigerApres()
    {
        $idOffre = filter_var($_POST['id_offre'] ?? null, FILTER_VALIDATE_INT);
        if ($idOffre !== false && $idOffre !== null) {
            header('Location: index.php?module=offre&action=detail&id=' . $idOffre);
        } else {
            header('Location: index.php?module=favori&action=liste');
        }
        exit;
    }

    public function print_content()
    {
        return $this->vue->close_buffer();
    }
}

?>