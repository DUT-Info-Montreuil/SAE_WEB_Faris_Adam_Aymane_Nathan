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

    public function creerPourAchat($reference, $id) {

        $req = self::$bdd->prepare("
        SELECT id_commercant, SUM(quantite) AS quantite
        FROM ligne_achat
        WHERE reference = ?
        AND id_habitant = ?
        GROUP BY id_commercant
        ");

        $req->execute([$reference, $id]);

        $groupes = $req->fetchAll();

        $insert = self::$bdd->prepare("
        INSERT INTO reservation
        (reference_achat, id_habitant, id_commercant,
         quantite, code_retrait)
        VALUES (?, ?, ?, ?, ?)
        ");

        $existe = self::$bdd->prepare("
        SELECT COUNT(*)
        FROM reservation
        WHERE code_retrait = ?
        ");

        foreach ($groupes as $g) {

            do {
                $code = $this->genererCode();

                $existe->execute([$code]);

            } while ($existe->fetchColumn() > 0);

            $insert->execute([
                $reference,
                $id,
                $g['id_commercant'],
                $g['quantite'],
                $code
            ]);
        }
    }

    public function codesAchat($reference, $id) {

        $req = self::$bdd->prepare("
        SELECT c.nom_commerce, r.code_retrait
        FROM reservation r
        JOIN commercant c
        ON c.id_commercant = r.id_commercant
        WHERE r.reference_achat = ?
        AND r.id_habitant = ?
        ORDER BY c.nom_commerce
        ");

        $req->execute([$reference, $id]);

        return $req->fetchAll();
    }

    public function reserver($idHabitant, $idOffre) {
        $req = self::$bdd->prepare("
            UPDATE offre SET quantite_disponible = quantite_disponible - 1
            WHERE id_offre = :id AND quantite_disponible > 0");
        $req->execute([':id' => $idOffre]);
        if ($req->rowCount() == 0) {
            return false;
        }

        // Insertion avec un code unique (on réessaie en cas de collision)
        for ($essai = 0; $essai < 5; $essai++) {
            try {
                $req = self::$bdd->prepare("
                    INSERT INTO reservation (quantite, id_habitant, id_offre, code_retrait)
                    VALUES (1, :habitant, :offre, :code)");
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
            UPDATE reservation r
            JOIN offre o ON o.id_offre = r.id_offre
            SET r.statut = 'retiree', r.date_retrait = NOW()
            WHERE r.id_reservation = :id
              AND o.id_commercant = :commercant
              AND r.statut = 'reservee'");
        $req->execute([':id' => $idReservation, ':commercant' => $idCommercant]);
        return $req->rowCount() > 0;
    }
}
?>
