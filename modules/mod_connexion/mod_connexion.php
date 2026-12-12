<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/cont_connexion.php';

class Mod_connexion
{
    private Cont_connexion $controleur;

    public function __construct()
    {
        $this->controleur = new Cont_connexion();
    }

    public function exec(): void
    {
        $action = (string) ($_GET['action'] ?? 'accueil');

        switch ($action) {
            case 'accueil':
                $this->controleur->ecran_accueil();
                break;

            case 'connexion':
                $this->controleur->form_connexion();
                break;

            case 'inscription':
                $this->controleur->form_inscription();
                break;

            case 'deconnexion':
                $this->controleur->deconnexion();
                break;

            default:
                $this->controleur->ecran_accueil();
                break;
        }
    }

    public function print_content(): string
    {
        return $this->controleur->print_content();
    }
}