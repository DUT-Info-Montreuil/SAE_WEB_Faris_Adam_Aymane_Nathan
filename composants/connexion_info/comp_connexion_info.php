<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/cont_connexion_info.php';

class Comp_connexion_info
{
    private Cont_connexion_info $controller;

    public function __construct()
    {
        $this->controller = new Cont_connexion_info();
    }

    public function affiche(): string
    {
        return $this->controller->getAffichage();
    }
}