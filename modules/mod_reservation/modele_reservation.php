<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('connexion.php');

class Modele_reservation extends connexion {

    public function reserver($idHabitant, $idOffre) {
        $req = self::$bdd->prepare("
            UPDATE offre SET quantite_disponible = quantite_disponible - 1
            WHERE id_offre = :id AND quantite_disponible > 0");
        $req->execute([':id' => $idOffre]);
        if ($req->rowCount() == 0) {
            return false;
        }

        $req = self::$bdd->prepare("
            INSERT INTO reservation (quantite, id_habitant, id_offre)
            VALUES (1, :habitant, :offre)");
        $req->execute([':habitant' => $idHabitant, ':offre' => $idOffre]);
        return self::$bdd->lastInsertId();
    }

    public function getReservation($idReservation, $idHabitant) {
        $req = self::$bdd->prepare("
            SELECT r.date_reservation, o.nom_produit, o.prix, o.heure_debut_retrait,
                   o.heure_limite_retrait, c.nom_commerce, c.adresse
            FROM reservation r
            JOIN offre o ON o.id_offre = r.id_offre
            JOIN commercant c ON c.id_commercant = o.id_commercant
            WHERE r.id_reservation = :id AND r.id_habitant = :habitant");
        $req->execute([':id' => $idReservation, ':habitant' => $idHabitant]);
        return $req->fetch();
    }
}
?>
