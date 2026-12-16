<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/cont_admin.php';

class Mod_admin
{
    private Cont_admin $controleur;

    public function __construct()
    {
        $this->controleur = new Cont_admin();
    }

    public function exec(): void
    {
        $action = (string) ($_GET['action'] ?? 'commerces');

        switch ($action) {
            case 'commerces':
                $this->controleur->commerces();
                break;

            case 'decider':
                $this->controleur->decider();
                break;

            default:
                http_response_code(404);
                $this->controleur->action_inconnue();
                break;
        }
    }

    public function print_content(): string
    {
        return $this->controleur->print_content();
    }
}
