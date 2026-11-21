<?php
// Échappe toute donnée affichée dans le HTML (protection XSS).
function e($texte) {
    return htmlspecialchars((string) $texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

class Vue_generique {
    public function __construct() {
        ob_start();
    }

    public function close_buffer() {
        return ob_get_clean();
    }
}
