<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('connexion.php');

class Modele_offre extends connexion {

    private $select = "
    SELECT o.id_offre, o.nom_produit, o.description, o.prix,
           o.categorie, o.quantite_disponible,
           o.heure_debut_retrait, o.heure_limite_retrait,
           o.id_commercant, c.nom_commerce, c.adresse
    FROM offre o
    JOIN commercant c ON c.id_commercant = o.id_commercant";

    public function getOffresDisponibles($motCle = '', $categorie = '') {
        $sql = $this->select . "
        WHERE c.statut_validation = 'valide'";

        $parametres = [];

        if ($motCle !== '') {
            $sql .= "
          AND (
              instr(lower(o.nom_produit), lower(:nom)) > 0
              OR instr(lower(o.description), lower(:description)) > 0
          )";

            $parametres['nom'] = $motCle;
            $parametres['description'] = $motCle;
        }

        if ($categorie !== '') {
            $sql .= " AND o.categorie = :categorie";
            $parametres['categorie'] = $categorie;
        }

        $sql .= " ORDER BY (o.quantite_disponible <= 0) ASC, o.heure_debut_retrait";

        $req = self::$bdd->prepare($sql);
        $req->execute($parametres);

        return $req->fetchAll();
    }

    public function getCategoriesDisponibles() {
        $req = self::$bdd->query("
        SELECT DISTINCT o.categorie
        FROM offre o
        JOIN commercant c ON c.id_commercant = o.id_commercant
        WHERE c.statut_validation = 'valide'
          AND o.categorie IS NOT NULL
          AND o.categorie <> ''
        ORDER BY o.categorie
    ");

        return $req->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getOffreById($id) {
        $req = self::$bdd->prepare($this->select . " WHERE o.id_offre = :id");
        $req->execute([':id' => $id]);
        return $req->fetch();
    }

    public function ajouterOffre($idCommercant, $nom, $description, $prix, $quantite, $debut, $fin) {
        $req = self::$bdd->prepare("
            INSERT INTO offre (nom_produit, description, prix, quantite_disponible,
                               heure_debut_retrait, heure_limite_retrait, id_commercant)
            VALUES (:nom, :description, :prix, :quantite, :debut, :fin, :commercant)");
        $req->execute([
            ':nom'         => $nom,
            ':description' => $description,
            ':prix'        => $prix,
            ':quantite'    => $quantite,
            ':debut'       => $debut,
            ':fin'         => $fin,
            ':commercant'  => $idCommercant
        ]);
        return self::$bdd->lastInsertId();
    }

    public function getOffresCommercant($idCommercant) {
        $req = self::$bdd->prepare($this->select . "
            WHERE o.id_commercant = :commercant
            ORDER BY o.heure_debut_retrait DESC");
        $req->execute([':commercant' => $idCommercant]);
        return $req->fetchAll();
    }

    public function getOffrePourCommercant($idOffre, $idCommercant) {
        $req = self::$bdd->prepare($this->select . "
            WHERE o.id_offre = :id AND o.id_commercant = :commercant");
        $req->execute([':id' => $idOffre, ':commercant' => $idCommercant]);
        return $req->fetch();
    }

    public function modifierOffre($idOffre, $idCommercant, $nom, $description, $prix, $quantite, $debut, $fin) {
        $req = self::$bdd->prepare("
            UPDATE offre
            SET nom_produit = :nom, description = :description, prix = :prix,
                quantite_disponible = :quantite,
                heure_debut_retrait = :debut, heure_limite_retrait = :fin
            WHERE id_offre = :id AND id_commercant = :commercant");
        $req->execute([
            ':nom'         => $nom,
            ':description' => $description,
            ':prix'        => $prix,
            ':quantite'    => $quantite,
            ':debut'       => $debut,
            ':fin'         => $fin,
            ':id'          => $idOffre,
            ':commercant'  => $idCommercant
        ]);
        return $req->rowCount() > 0;
    }

    public function offreALesReservationsEnCours($idOffre) {
        $req = self::$bdd->prepare("
            SELECT COUNT(*) FROM reservation
            WHERE id_offre = :id AND statut = 'en_cours'");
        $req->execute([':id' => $idOffre]);
        return (int) $req->fetchColumn() > 0;
    }

    public function supprimerOffre($idOffre, $idCommercant) {
        $req = self::$bdd->prepare("
            DELETE FROM offre
            WHERE id_offre = :id AND id_commercant = :commercant");
        $req->execute([':id' => $idOffre, ':commercant' => $idCommercant]);
        return $req->rowCount() > 0;
    }

    public function getNomCommerce($idCommercant) {
        $req = self::$bdd->prepare("
            SELECT nom_commerce FROM commercant
            WHERE id_commercant = :commercant");
        $req->execute([':commercant' => $idCommercant]);
        $nom = $req->fetchColumn();
        return $nom === false ? '' : (string) $nom;
    }

    public function compterOffresActives($idCommercant) {
        $req = self::$bdd->prepare("
            SELECT COUNT(*) FROM offre
            WHERE id_commercant = :commercant
              AND quantite_disponible > 0");
        $req->execute([':commercant' => $idCommercant]);
        return (int) $req->fetchColumn();
    }
}