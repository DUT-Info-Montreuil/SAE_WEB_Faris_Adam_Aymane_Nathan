<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/cont_profil.php';

class Mod_profil
{
    private Cont_profil $controleur;

    public function __construct()
    {
        $this->controleur = new Cont_profil();
    }

    public function exec(): void
    {
        $action = (string) ($_GET['action'] ?? 'voir');

        switch ($action) {
            case 'voir':
                $this->controleur->voir();
                break;

            case 'editer':
                $this->controleur->editer();
                break;

            case 'preferences_notifications':
                $this->controleur->preferences_notifications();
                break;

            case 'mes_avis':
                $this->controleur->mes_avis();
                break;

            case 'aide_contact':
                $this->controleur->aide_contact();
                break;

            case 'partager_commerce':
                $this->controleur->partager_commerce();
                break;

            case 'avis_clients':
                $this->controleur->avis_clients();
                break;

            default:
                $this->controleur->voir();
                break;
        }
    }

    public function print_content(): string
    {
        return $this->controleur->print_content();
    }
}