<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once __DIR__ . '/../mod_offre/modele_offre.php';

class Modele_panier {
    private $modeleOffre;

    public function __construct() {
        $this->modeleOffre = new Modele_offre();
    }

    // Le panier contient seulement les identifiants et les quantités.
    // Les prix et les stocks viennent du modèle des offres.
    public function lire($panier) {
        $lignes = [];
        $total = 0;
        $actualise = false;

        if ($panier) {
            foreach ($this->modeleOffre->getOffresDisponibles() as $offre) {
                $id = $offre['id_offre'];
                if (!isset($panier[$id])) {
                    continue;
                }

                $quantite = min($panier[$id], (int) $offre['quantite_disponible']);
                if ($quantite < $panier[$id]) {
                    $actualise = true;
                }
                $offre['quantite'] = $quantite;
                // Calcul en centimes pour additionner des nombres entiers.
                $offre['sous_total'] = (int) round($offre['prix'] * 100) * $quantite;
                $total += $offre['sous_total'];
                $lignes[$id] = $offre;
            }
        }

        return [
            'lignes' => $lignes,
            'total' => $total,
            'actualise' => $actualise || count($lignes) !== count($panier)
        ];
    }

    public function stock($id) {
        foreach ($this->modeleOffre->getOffresDisponibles() as $offre) {
            if ((int) $offre['id_offre'] === $id) {
                return (int) $offre['quantite_disponible'];
            }
        }
        return 0;
    }
}
