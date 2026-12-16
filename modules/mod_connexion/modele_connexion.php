<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../connexion.php';

class Modele_connexion extends connexion
{
    public function emailExiste(string $email): bool
    {
        $req = self::$bdd->prepare("
            SELECT COUNT(*) FROM (
                SELECT email FROM habitant
                UNION ALL SELECT email FROM commercant
                UNION ALL SELECT email FROM administrateur
            ) WHERE email = :email");
        $req->execute([':email' => $email]);
        return (int) $req->fetchColumn() > 0;
    }

    public function ajouterHabitant(string $nom, string $prenom, string $email, string $mdp, string $allergenes = ''): void
    {
        $req = self::$bdd->prepare("
            INSERT INTO habitant (nom, prenom, email, mot_de_passe_hash)
            VALUES (:nom, :prenom, :email, :hash)");
        $req->execute([
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'  => $email,
            ':hash'   => password_hash($mdp, PASSWORD_DEFAULT)
        ]);
    }

    public function ajouterCommercant(string $nomCommerce, string $adresse, string $email, string $mdp): void
    {
        $req = self::$bdd->prepare("
            INSERT INTO commercant (nom_commerce, adresse, email, mot_de_passe_hash)
            VALUES (:nom, :adresse, :email, :hash)");
        $req->execute([
            ':nom'     => $nomCommerce,
            ':adresse' => $adresse,
            ':email'   => $email,
            ':hash'    => password_hash($mdp, PASSWORD_DEFAULT)
        ]);
    }

    /**
     * @return array<string, mixed>|string
     */
    public function verifierConnexion(string $email, string $mdp): array|string
    {
        $req = self::$bdd->prepare("
            SELECT id_habitant AS id, prenom || ' ' || nom AS nom, mot_de_passe_hash, statut_compte
            FROM habitant WHERE email = :email");
        $req->execute([':email' => $email]);
        $u = $req->fetch();
        if ($u && password_verify($mdp, (string) $u['mot_de_passe_hash'])) {
            if ($u['statut_compte'] !== 'actif') {
                return 'suspendu';
            }
            return ['id' => $u['id'], 'nom' => $u['nom'], 'role' => 'habitant'];
        }

        $req = self::$bdd->prepare("
            SELECT id_commercant AS id, nom_commerce AS nom, mot_de_passe_hash,
                   statut_validation, statut_compte
            FROM commercant WHERE email = :email");
        $req->execute([':email' => $email]);
        $u = $req->fetch();
        if ($u && password_verify($mdp, (string) $u['mot_de_passe_hash'])) {
            if ($u['statut_validation'] === 'en_attente') {
                return 'attente';
            }
            if ($u['statut_validation'] === 'refuse') {
                return 'refuse';
            }
            if ($u['statut_compte'] !== 'actif') {
                return 'suspendu';
            }
            return ['id' => $u['id'], 'nom' => $u['nom'], 'role' => 'commercant'];
        }

        $req = self::$bdd->prepare("
            SELECT id_admin AS id, nom, mot_de_passe_hash
            FROM administrateur WHERE email = :email");
        $req->execute([':email' => $email]);
        $u = $req->fetch();
        if ($u && password_verify($mdp, (string) $u['mot_de_passe_hash'])) {
            return ['id' => $u['id'], 'nom' => $u['nom'], 'role' => 'admin'];
        }

        return 'incorrect';
    }
}