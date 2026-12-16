<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/vue_connexion_info.php';

class Cont_connexion_info
{
    private Vue_connexion_info $vue;

    public function __construct()
    {
        $this->vue = new Vue_connexion_info();
    }

    public function getAffichage(): string
    {
        return $this->vue->getAffichage();
    }
}