<?php

namespace mod_favori;
use connexion;

if (!defined('APP_SECURE')) die('Accès interdit.');
require_once('connexion.php');

class Modele_favori extends connexion
{

    // Commerces favoris d'un habitant
    public function getFavoris($idHabitant)
    {
        $req = self::$bdd->prepare("
            SELECT c.id_commercant, c.nom_commerce
            FROM favori f
            JOIN commercant c ON c.id_commercant = f.id_commercant
            WHERE f.id_habitant = :habitant
            ORDER BY c.nom_commerce");
        $req->execute([':habitant' => $idHabitant]);
        return $req->fetchAll();
    }

    // Un commerce, seulement s'il est dans les favoris de l'habitant
    public function getFavori($idHabitant, $idCommercant)
    {
        $req = self::$bdd->prepare("
            SELECT c.id_commercant, c.nom_commerce
            FROM favori f
            JOIN commercant c ON c.id_commercant = f.id_commercant
            WHERE f.id_habitant = :habitant AND f.id_commercant = :commercant");
        $req->execute([':habitant' => $idHabitant, ':commercant' => $idCommercant]);
        return $req->fetch();
    }

    public function estFavori($idHabitant, $idCommercant)
    {
        return (bool)$this->getFavori($idHabitant, $idCommercant);
    }

    // Ajoute le favori seulement si le commerce existe et est validé
    public function ajouter($idHabitant, $idCommercant)
    {
        $req = self::$bdd->prepare("
            INSERT OR IGNORE INTO favori (id_habitant, id_commercant)
            SELECT :habitant, id_commercant
            FROM commercant
            WHERE id_commercant = :commercant AND statut_validation = 'valide'");
        $req->execute([':habitant' => $idHabitant, ':commercant' => $idCommercant]);
        return $req->rowCount() > 0;
    }

    public function retirer($idHabitant, $idCommercant)
    {
        $req = self::$bdd->prepare("
            DELETE FROM favori
            WHERE id_habitant = :habitant AND id_commercant = :commercant");
        $req->execute([':habitant' => $idHabitant, ':commercant' => $idCommercant]);
        return $req->rowCount() > 0;
    }

    // Offres d'un commerce favori (épuisées à la fin)
    public function getOffresCommerce($idCommercant)
    {
        $req = self::$bdd->prepare("
            SELECT id_offre, nom_produit, prix, quantite_disponible,
                   heure_debut_retrait, heure_limite_retrait
            FROM offre
            WHERE id_commercant = :commercant
            ORDER BY (quantite_disponible <= 0) ASC, heure_debut_retrait");
        $req->execute([':commercant' => $idCommercant]);
        return $req->fetchAll();
    }
}

?>