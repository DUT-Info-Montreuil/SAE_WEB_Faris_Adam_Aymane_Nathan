<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('connexion.php');

class Modele_offre extends connexion {

    private $select = "
        SELECT o.id_offre, o.nom_produit, o.description, o.prix,
               o.quantite_disponible, o.heure_debut_retrait, o.heure_limite_retrait,
               c.nom_commerce, c.adresse
        FROM offre o
        JOIN commercant c ON c.id_commercant = o.id_commercant";

    // Offres encore disponibles, de commerçants validés
    public function getOffresDisponibles() {
        $req = self::$bdd->query($this->select . "
            WHERE o.quantite_disponible > 0 AND c.statut_validation = 'valide'
            ORDER BY o.heure_debut_retrait");
        return $req->fetchAll();
    }

    public function getOffreById($id) {
        $req = self::$bdd->prepare($this->select . " WHERE o.id_offre = :id");
        $req->execute([':id' => $id]);
        return $req->fetch();
    }
}
?>
