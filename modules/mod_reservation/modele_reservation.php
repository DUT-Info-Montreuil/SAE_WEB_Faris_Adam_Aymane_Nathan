<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('connexion.php');

class Modele_reservation extends connexion {

    private function genererCode() {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 3; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        return $code . '-' . random_int(10, 99);   // ex. A7K-29
    }

    public function reserver($idHabitant, $idOffre) {
        $req = self::$bdd->prepare("
            UPDATE offre SET quantite_disponible = quantite_disponible - 1
            WHERE id_offre = :id AND quantite_disponible > 0");
        $req->execute([':id' => $idOffre]);
        if ($req->rowCount() == 0) {
            return false;
        }

        for ($essai = 0; $essai < 5; $essai++) {
            try {
                $req = self::$bdd->prepare("
                    INSERT INTO reservation (quantite, prix_unitaire, id_habitant, id_offre, code_retrait)
                    SELECT 1, prix, :habitant, id_offre, :code
                    FROM offre
                    WHERE id_offre = :offre");
                $req->execute([
                    ':habitant' => $idHabitant,
                    ':offre'    => $idOffre,
                    ':code'     => $this->genererCode()
                ]);
                return self::$bdd->lastInsertId();
            } catch (PDOException $e) {
                if ($e->getCode() != 23000) throw $e;   // 23000 = doublon
            }
        }
        return false;
    }

    public function getReservation($idReservation, $idHabitant) {
        $req = self::$bdd->prepare("
            SELECT r.date_reservation, r.code_retrait, o.nom_produit, o.prix,
                   o.heure_debut_retrait, o.heure_limite_retrait,
                   c.nom_commerce, c.adresse
            FROM reservation r
            JOIN offre o ON o.id_offre = r.id_offre
            JOIN commercant c ON c.id_commercant = o.id_commercant
            WHERE r.id_reservation = :id AND r.id_habitant = :habitant");
        $req->execute([':id' => $idReservation, ':habitant' => $idHabitant]);
        return $req->fetch();
    }

    public function getReservationParCode($code, $idCommercant) {
        $req = self::$bdd->prepare("
        SELECT r.id_reservation, r.quantite, r.statut, h.prenom,
               o.nom_produit, o.heure_limite_retrait
        FROM reservation r
        JOIN offre o ON o.id_offre = r.id_offre
        JOIN habitant h ON h.id_habitant = r.id_habitant
        WHERE r.code_retrait = :code AND o.id_commercant = :commercant");
        $req->execute([':code' => $code, ':commercant' => $idCommercant]);
        return $req->fetch();
    }

    public function validerRetrait($idReservation, $idCommercant) {
        $req = self::$bdd->prepare("
        UPDATE reservation
        SET statut = 'recuperee'
        WHERE id_reservation = :id
          AND statut = 'en_cours'
          AND id_offre IN (SELECT id_offre FROM offre WHERE id_commercant = :commercant)");
        $req->execute([':id' => $idReservation, ':commercant' => $idCommercant]);
        return $req->rowCount() > 0;
    }

    public function getHistoriqueVentes($idCommercant) {
        $req = self::$bdd->prepare("
        SELECT o.id_offre, o.nom_produit, r.prix_unitaire AS prix,
               SUM(r.quantite) AS quantite_vendue
        FROM reservation r
        JOIN offre o ON o.id_offre = r.id_offre
        WHERE o.id_commercant = :commercant
          AND r.statut = 'recuperee'
        GROUP BY o.id_offre, o.nom_produit, r.prix_unitaire
        ORDER BY MAX(r.date_reservation) DESC");
        $req->execute([':commercant' => $idCommercant]);
        return $req->fetchAll();
    }
}
?>
