<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../connexion.php';

class Modele_profil extends connexion
{
    public function getInfosUtilisateur(int|string $id, string$role): ?array
    {
        if ($role === 'habitant') {
            $req = self::$bdd->prepare("
                SELECT id_habitant AS id, nom, prenom, email, mot_de_passe_hash
                FROM habitant
                WHERE id_habitant = :id");
            $req->execute([':id' =>$id]);
            $utilisateur =$req->fetch();

            if ($utilisateur) {
                $utilisateur['nom_affiche'] = trim((string)$utilisateur['prenom'] . ' ' . (string) $utilisateur['nom']);$utilisateur['role_libelle'] = 'Habitant';
                return $utilisateur;
            }
        }

        if ($role === 'commercant') {
            $req = self::$bdd->prepare("
                SELECT id_commercant AS id, nom_commerce, adresse, email, mot_de_passe_hash
                FROM commercant
                WHERE id_commercant = :id");
            $req->execute([':id' =>$id]);
            $utilisateur =$req->fetch();

            if ($utilisateur) {$utilisateur['nom_affiche'] = $utilisateur['nom_commerce'];$utilisateur['role_libelle'] = 'Commerçant vérifié';
                return $utilisateur;
            }
        }

        if ($role === 'admin') {
            $req = self::$bdd->prepare("
                SELECT id_admin AS id, nom AS nom_affiche, email, mot_de_passe_hash
                FROM administrateur
                WHERE id_admin = :id");
            $req->execute([':id' =>$id]);
            $utilisateur =$req->fetch();

            if ($utilisateur) {$utilisateur['role_libelle'] = 'Admin';
                return $utilisateur;
            }
        }

        return null;
    }

    public function getStatsCommercant(int|string $idCommercant): array
    {
        $reqVentes = self::$bdd->prepare("
            SELECT COALESCE(SUM(r.quantite), 0) AS total_ventes
            FROM reservation r
            JOIN offre o ON o.id_offre = r.id_offre
            WHERE o.id_commercant = :id
              AND r.statut != 'annulee'");
        $reqVentes->execute([':id' =>$idCommercant]);
        $ventes = (int)$reqVentes->fetchColumn();

        $noteTexte = '—';
        try {
            $reqNote = self::$bdd->prepare("
                SELECT AVG(note)
                FROM avis
                WHERE id_commercant = :id");
            $reqNote->execute([':id' =>$idCommercant]);
            $moyenne =$reqNote->fetchColumn();
            if ($moyenne !== false &&$moyenne !== null) {
                $noteTexte = number_format((float) $moyenne, 1, ',', ' ') . ' / 5';
            }
        } catch (PDOException) {
            $noteTexte = '—';
        }

        return [
            'ventes' => $ventes,
            'note'   => $noteTexte
        ];
    }

    public function emailDejaPrisParAutre(string $email, int|string $idCourant, string$roleCourant): bool
    {
        $req = self::$bdd->prepare("
            SELECT COUNT(*) FROM (
                SELECT email FROM habitant WHERE NOT (:role = 'habitant' AND id_habitant = :id)
                UNION ALL
                SELECT email FROM commercant WHERE NOT (:role = 'commercant' AND id_commercant = :id)
                UNION ALL
                SELECT email FROM administrateur WHERE NOT (:role = 'admin' AND id_admin = :id)
            ) WHERE email = :email");
        $req->execute([
            ':email' => $email,
            ':id'    => $idCourant,
            ':role'  => $roleCourant
        ]);
        return (int) $req->fetchColumn() > 0;
    }

    public function mettreAJourIdentiteHabitant(int|string $idHabitant, string $prenom, string$nom): void
    {
        $req = self::$bdd->prepare("
            UPDATE habitant
            SET prenom = :prenom, nom = :nom
            WHERE id_habitant = :id");
        $req->execute([
            ':prenom' => $prenom,
            ':nom'    => $nom,
            ':id'     => $idHabitant
        ]);
    }

    public function mettreAJourCommerce(int|string $idCommercant, string $nomCommerce, string$adresse): void
    {
        $req = self::$bdd->prepare("
            UPDATE commercant
            SET nom_commerce = :nom_commerce, adresse = :adresse
            WHERE id_commercant = :id");
        $req->execute([
            ':nom_commerce' => $nomCommerce,
            ':adresse'      => $adresse,
            ':id'           => $idCommercant
        ]);
    }

    public function mettreAJourEmail(int|string $id, string $role, string$nouvelEmail): void
    {
        if ($role === 'habitant') {
            $req = self::$bdd->prepare("UPDATE habitant SET email = :email WHERE id_habitant = :id");
        } elseif ($role === 'commercant') {
            $req = self::$bdd->prepare("UPDATE commercant SET email = :email WHERE id_commercant = :id");
        } elseif ($role === 'admin') {
            $req = self::$bdd->prepare("UPDATE administrateur SET email = :email WHERE id_admin = :id");
        } else {
            return;
        }

        $req->execute([
            ':email' => $nouvelEmail,
            ':id'    => $id
        ]);
    }

    public function mettreAJourMotDePasse(int|string $id, string $role, string$nouveauMdp): void
    {
        $hash = password_hash($nouveauMdp, PASSWORD_DEFAULT);

        if ($role === 'habitant') {
            $req = self::$bdd->prepare("UPDATE habitant SET mot_de_passe_hash = :hash WHERE id_habitant = :id");
        } elseif ($role === 'commercant') {
            $req = self::$bdd->prepare("UPDATE commercant SET mot_de_passe_hash = :hash WHERE id_commercant = :id");
        } elseif ($role === 'admin') {
            $req = self::$bdd->prepare("UPDATE administrateur SET mot_de_passe_hash = :hash WHERE id_admin = :id");
        } else {
            return;
        }

        $req->execute([
            ':hash' => $hash,
            ':id'   => $id
        ]);
    }

    public function getStatsAchats(int|string $idHabitant): array
    {
        $req = self::$bdd->prepare("
            SELECT COALESCE(SUM(r.quantite), 0) AS total_achats,
                   COALESCE(SUM(r.quantite * (COALESCE(o.prix_initial, o.prix * 2) - o.prix)), 0) AS total_economise
            FROM reservation r
            JOIN offre o ON o.id_offre = r.id_offre
            WHERE r.id_habitant = :id
              AND r.statut != 'annulee'");
        $req->execute([':id' =>$idHabitant]);
        $stats =$req->fetch();

        $achats = isset($stats['total_achats']) ? (int)$stats['total_achats'] : 0;
        $economises = isset($stats['total_economise']) ? round((float) $stats['total_economise'], 2) : 0.0;

        return [
            'achats'     => $achats,
            'economises' => $economises
        ];
    }
}