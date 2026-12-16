<?php
if (!defined('APP_SECURE')) die('Accès interdit.');
require_once __DIR__ . '/modele_panier.php';
require_once __DIR__ . '/vue_panier.php';

class Cont_panier {
    private $vue;
    private $modele;

    public function __construct() {
        $this->vue = new Vue_panier();
        $this->modele = new Modele_panier();
    }

    private function estHabitant() {
        return isset($_SESSION['login'], $_SESSION['id'])
            && ($_SESSION['role'] ?? '') === 'habitant';
    }

    public function liste() {
        if (!$this->estHabitant()) {
            http_response_code(403);
            $this->erreur('Connectez-vous avec un compte habitant pour accéder au panier.');
            return;
        }

        $id = $_SESSION['id'];
        $contenu = $this->modele->lire($_SESSION['panier'][$id] ?? []);
        $message = $_SESSION['message_panier'][$id] ?? '';
        unset($_SESSION['message_panier'][$id]);

        if ($contenu['actualise']) {
            $_SESSION['panier'][$id] = [];
            foreach ($contenu['lignes'] as $cle => $ligne) {
                $_SESSION['panier'][$id][$cle] = $ligne['quantite'];
            }
            $message = 'Le panier a été ajusté selon les stocks disponibles.';
        }
        $this->vue->liste($contenu['lignes'], $contenu['total'], $message);
    }

    public function modifier($action) {
        if (!$this->estHabitant()) {
            http_response_code(403);
            $this->erreur('Cette action est réservée aux habitants connectés.');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            $this->erreur('Utilisez les boutons du panier.');
            return;
        }
        $jeton = $_POST['csrf_token'] ?? '';
        if (!is_string($jeton) || empty($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $jeton)) {
            http_response_code(403);
            $this->erreur('Formulaire expiré. Rechargez la page.');
            return;
        }
        $id = $_SESSION['id'];
        if (in_array($action, ['acheter', 'payer', 'annuler'], true)) {
            $this->paiement($action, $id);
            return;
        }
        $offre = filter_input(INPUT_POST, 'id_offre', FILTER_VALIDATE_INT);
        if (!$offre || $offre < 1) {
            http_response_code(400);
            $this->erreur('Offre invalide.');
            return;
        }

        unset($_SESSION['paiement'][$id]);
        $quantite = $_SESSION['panier'][$id][$offre] ?? 0;
        if ($action === 'ajouter') {
            $stock = $this->modele->stock($offre);
            if ($stock > $quantite) {
                $_SESSION['panier'][$id][$offre] = $quantite + 1;
            } else {
                $_SESSION['message_panier'][$id] = 'Stock insuffisant pour cet ajout.';
            }
        } elseif ($action === 'diminuer' && $quantite > 1) {
            $_SESSION['panier'][$id][$offre] = $quantite - 1;
        } else {
            unset($_SESSION['panier'][$id][$offre]);
        }

        // Recharger la page après cette redirection ne répète pas l'ajout.
        header('Location: index.php?module=panier&action=liste', true, 303);
        exit;
    }

    private function paiement($action, $id) {
        $panier = $_SESSION['panier'][$id] ?? [];
        $recap = $_SESSION['paiement'][$id] ?? null;
        if ($action === 'acheter') {
            $contenu = $this->modele->lire($panier);
            if ($panier && !$contenu['actualise']) {
                $reference = bin2hex(random_bytes(16));
                $_SESSION['paiement'][$id] = [
                    'reference' => $reference,
                    'panier' => $panier,
                    'lignes' => $contenu['lignes']
                ];
                $this->vue->paiement($contenu, $reference);
                return;
            }
            $message = 'Vérifie ton panier avant de payer.';
        } elseif (!$recap || $recap['reference'] !== ($_POST['reference'] ?? '')) {
            $message = 'Ce paiement a déjà été traité ou a expiré.';
        } else {
            // Le même formulaire ne peut pas servir deux fois.
            unset($_SESSION['paiement'][$id]);
            if ($action === 'annuler') {
                $message = 'Paiement annulé. Ton panier est conservé.';
            } elseif ($this->modele->payer($id, $panier, $recap)) {

                unset($_SESSION['panier'][$id]);

                $_SESSION['dernier_achat'][$id] = $recap['reference'];

                header(
                    'Location: index.php?module=reservation&action=achat',
                    true,
                    303
                );

                exit;

            } else {
                $message = 'Paiement non effectué. Vérifie ton panier et les stocks.';
            }
        }
        $_SESSION['message_panier'][$id] = $message;
        header('Location: index.php?module=panier&action=liste', true, 303);
        exit;
    }

    public function erreur($texte) {
        $this->vue->erreur($texte);
    }

    public function print_content() {
        return $this->vue->close_buffer();
    }
}
