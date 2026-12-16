<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/vue_menu_nav.php';

class Cont_menu_nav
{
    private Vue_menu_nav $vue;

    public function __construct()
    {
        $this->vue = new Vue_menu_nav();
    }

    public function getAffichage(): string
    {
        return $this->vue->getAffichage();
    }
}