<?php

namespace mod_favori;

if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('cont_favori.php');

class Mod_favori
{
    private $controleur;

    public function __construct()
    {
        $this->controleur = new Cont_favori();
    }

    public function exec()
    {
        $action = isset($_GET['action']) ? $_GET['action'] : 'liste';

        switch ($action) {
            case 'liste':
                $this->controleur->liste();
                break;

            case 'offres':
                $this->controleur->offres();
                break;

            case 'ajouter':
                $this->controleur->ajouter();
                break;

            case 'retirer':
                $this->controleur->retirer();
                break;

            default:
                echo "<p>Action inconnue.</p>";
                break;
        }
    }

    public function print_content()
    {
        return $this->controleur->print_content();
    }
}

?>