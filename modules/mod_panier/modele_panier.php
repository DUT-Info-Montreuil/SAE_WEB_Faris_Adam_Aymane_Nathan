<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once __DIR__ . '/../mod_offre/modele_offre.php';
require_once __DIR__ . '/../mod_reservation/modele_reservation.php';

class Modele_panier extends connexion {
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

    // Un seul achat pour tout le panier, avec une ligne par offre.
    public function payer($id, $panier, $recap) {
        if (!$panier || $panier !== $recap['panier']) {
            return false;
        }
        try {
            self::$bdd->beginTransaction();
            $contenu = $this->lire($panier);
            if ($contenu['actualise'] || $contenu['lignes'] !== $recap['lignes']) {
                self::$bdd->rollBack();
                return false;
            }
            $stock = self::$bdd->prepare('UPDATE offre
                SET quantite_disponible = quantite_disponible - :q
                WHERE id_offre = :offre AND quantite_disponible >= :q');
            $achat = self::$bdd->prepare('INSERT INTO ligne_achat
                (reference, id_habitant, id_offre, id_commercant, nom_produit, quantite, prix_centimes)
                SELECT :ref, :habitant, id_offre, id_commercant, nom_produit, :q, :prix
                FROM offre WHERE id_offre = :offre');
            foreach ($contenu['lignes'] as $offre => $ligne) {
                $params = ['offre' => $offre, 'q' => $ligne['quantite']];
                $stock->execute($params);
                if ($stock->rowCount() !== 1) {
                    self::$bdd->rollBack();
                    return false;
                }
                $params['ref'] = $recap['reference'];
                $params['habitant'] = $id;
                $params['prix'] = (int) round($ligne['prix'] * 100);
                $achat->execute($params);
            }
            $reservations = new Modele_reservation();

            $reservations->creerPourAchat(
                $recap['reference'],
                $id
            );

            self::$bdd->commit();

            return true;
        } catch (PDOException $e) {
            if (self::$bdd->inTransaction()) {
                self::$bdd->rollBack();
            }
            error_log($e->getMessage());
            return false;
        }
    }
}
