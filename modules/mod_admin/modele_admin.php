<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../connexion.php';

class Modele_admin extends connexion
{
    /**
     * Commerçants dont l'inscription attend une décision.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getCommercantsEnAttente(): array
    {
        $req = self::$bdd->query("
            SELECT id_commercant, nom_commerce, description, adresse,
                   horaires_habituels, email
            FROM commercant
            WHERE statut_validation = 'en_attente'
            ORDER BY id_commercant");

        return $req->fetchAll();
    }

    /**
     * Dernières décisions prises (commerces acceptés ou refusés).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getDernieresDecisions(int $limite = 10): array
    {
        $req = self::$bdd->prepare("
            SELECT id_commercant, nom_commerce, statut_validation, date_validation
            FROM commercant
            WHERE statut_validation IN ('valide', 'refuse')
            ORDER BY date_validation DESC, id_commercant DESC
            LIMIT :limite");
        $req->bindValue(':limite', $limite, PDO::PARAM_INT);
        $req->execute();

        return $req->fetchAll();
    }

    /**
     * Enregistre la décision de l'administrateur.
     * Ne change que les commerces encore en attente : un commerce déjà
     * traité (ou inexistant) renvoie false.
     */
    public function decider(int $idCommercant, string $statut, int $idAdmin): bool
    {
        $req = self::$bdd->prepare("
            UPDATE commercant
            SET statut_validation = :statut,
                date_validation = datetime('now'),
                id_admin = :admin
            WHERE id_commercant = :id
              AND statut_validation = 'en_attente'");
        $req->execute([
            ':statut' => $statut,
            ':admin'  => $idAdmin,
            ':id'     => $idCommercant
        ]);

        return $req->rowCount() > 0;
    }
}
