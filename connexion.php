<?php
if (!defined('APP_SECURE')) die('Accès interdit.');

// Connexion à la base
class connexion {
    protected static $bdd;

    public function __construct() {}

    public static function initConnexion() {
        $fichier = __DIR__ . '/data/0gaspi.sqlite';
        if (!is_file($fichier)) {
            die('Base introuvable : lancez php bdscript/creer-base.php');
        }
        self::$bdd = new PDO('sqlite:' . $fichier);
        self::$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        self::$bdd->exec('PRAGMA foreign_keys = ON');
    }
}
?>
