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
               COALESCE(o.nom_produit, 'Panier') AS nom_produit,
               o.heure_limite_retrait
        FROM reservation r
        LEFT JOIN offre o ON o.id_offre = r.id_offre
        JOIN habitant h ON h.id_habitant = r.id_habitant
        WHERE r.code_retrait = :code
        AND COALESCE(r.id_commercant, o.id_commercant) 
                = CAST(:commercant AS INTEGER)
    ");

        $req->execute([
            ':code' => $code,
            ':commercant' => $idCommercant
        ]);

        return $req->fetch();
    }

    public function validerRetrait($idReservation, $idCommercant) {
        $req = self::$bdd->prepare("
        UPDATE reservation
        SET statut = 'recuperee'
        WHERE id_reservation = :id
        AND statut = 'en_cours'
        AND COALESCE(id_commercant, (
            SELECT o.id_commercant
            FROM offre o
            WHERE o.id_offre = reservation.id_offre
        )) = CAST(:commercant AS INTEGER)
    ");

        $req->execute([
            ':id' => $idReservation,
            ':commercant' => $idCommercant
        ]);

        return $req->rowCount() > 0;
    }

    public function getHistoriqueVentes($idCommercant) {
        $req = self::$bdd->prepare("
        SELECT id_offre, nom_produit, prix,
               SUM(quantite) AS quantite_vendue
        FROM (
            SELECT o.id_offre, o.nom_produit,
                   r.prix_unitaire AS prix,
                   r.quantite, r.date_reservation AS date_vente
            FROM reservation r
            JOIN offre o ON o.id_offre = r.id_offre
            WHERE o.id_commercant = :commercant
              AND r.statut = 'recuperee'
              AND r.reference_achat IS NULL

            UNION ALL

            SELECT l.id_offre, l.nom_produit,
                   l.prix_centimes / 100.0 AS prix,
                   l.quantite, l.date_achat AS date_vente
            FROM ligne_achat l
            JOIN reservation r
                ON r.reference_achat = l.reference
                AND r.id_commercant = l.id_commercant
            WHERE l.id_commercant = :commercant
              AND r.statut = 'recuperee'
        ) AS ventes
        GROUP BY id_offre, nom_produit, prix
        ORDER BY MAX(date_vente) DESC
    ");

        $req->execute([':commercant' => $idCommercant]);
        return $req->fetchAll();
    }

    public function ajouterAvis($reservation, $habitant, $note, $commentaire) {

        $req = self::$bdd->prepare("
        INSERT INTO avis (
            id_reservation,
            id_habitant,
            id_commercant,
            note,
            commentaire
        )

        SELECT r.id_reservation,
               r.id_habitant,
               COALESCE(r.id_commercant, o.id_commercant),
               ?,
               ?

        FROM reservation r

        LEFT JOIN offre o
            ON o.id_offre = r.id_offre

        LEFT JOIN avis a
            ON a.id_reservation = r.id_reservation

        WHERE r.id_reservation = ?
        AND r.id_habitant = ?
        AND r.statut = 'recuperee'
        AND a.id_avis IS NULL
    ");

        $req->execute([
            $note,
            $commentaire,
            $reservation,
            $habitant
        ]);

        return $req->rowCount() === 1;
    }


    public function parStatut($id, $statut) {

        $sql = "SELECT r.id_reservation, r.code_retrait, r.date_reservation,
                   c.nom_commerce, c.adresse, a.note, a.commentaire,
                   COALESCE(l.nom_produit, o.nom_produit) AS produit,
                   COALESCE(l.quantite, r.quantite) AS quantite,
                   COALESCE(l.prix_centimes / 100.0,
                            r.prix_unitaire) AS prix,
                   o.heure_debut_retrait,
                   o.heure_limite_retrait

            FROM reservation r

            LEFT JOIN avis a
                ON a.id_reservation = r.id_reservation
                AND a.id_habitant = r.id_habitant
            
            LEFT JOIN ligne_achat l
                ON l.reference = r.reference_achat
                AND l.id_commercant = r.id_commercant
                AND l.id_habitant = r.id_habitant

            LEFT JOIN offre o
                ON o.id_offre = COALESCE(l.id_offre, r.id_offre)

            LEFT JOIN commercant c
                ON c.id_commercant =
                   COALESCE(r.id_commercant, o.id_commercant)

            WHERE r.id_habitant = ?
            AND r.statut = ?

            ORDER BY r.id_reservation DESC, l.id_offre";

        $requete = self::$bdd->prepare($sql);
        $requete->execute([$id, $statut]);

        $reservations = [];

        foreach ($requete->fetchAll(PDO::FETCH_ASSOC) as $ligne) {

            $numero = $ligne['id_reservation'];

            $reservations[$numero][] = $ligne;
        }

        return $reservations;
    }
}
?>
