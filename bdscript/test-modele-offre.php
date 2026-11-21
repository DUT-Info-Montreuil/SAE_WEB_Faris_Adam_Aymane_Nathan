<?php
define('APP_SECURE', true);
chdir(__DIR__ . '/..');
require_once('connexion.php');
require_once('modules/mod_offre/modele_offre.php');
connexion::initConnexion();

$m = new Modele_offre();
$ok = true;
function verifier($nom, $cond) {
    global $ok;
    echo ($cond ? 'OK    ' : 'ECHEC ') . $nom . "\n";
    $ok = $ok && $cond;
}

$offres = $m->getOffresDisponibles();
verifier('des offres sont renvoyées', count($offres) > 0);
verifier('aucune offre à quantité 0', count(array_filter($offres, fn($o) => $o['quantite_disponible'] <= 0)) === 0);
verifier('getOffreById(1) trouve une offre', $m->getOffreById(1) !== false);
verifier('getOffreById(9999) ne trouve rien', $m->getOffreById(9999) === false);
verifier("injection SQL neutralisée (rien trouvé)", $m->getOffreById("1 OR 1=1") === false);
exit($ok ? 0 : 1);
