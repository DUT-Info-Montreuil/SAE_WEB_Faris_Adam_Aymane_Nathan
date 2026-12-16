<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/vue_admin.php';
require_once __DIR__ . '/modele_admin.php';

class Cont_admin
{
    private Vue_admin $vue;
    private Modele_admin $modele;

    public function __construct()
    {
        $this->vue = new Vue_admin();
        $this->modele = new Modele_admin();
    }

    // Seul un administrateur connecté peut utiliser ce module
    private function verifierAdmin(): bool
    {
        if (!isset($_SESSION['login'])) {
            http_response_code(401);
            $this->vue->acces_refuse("Vous devez être connecté en tant qu'administrateur.", true);
            return false;
        }

        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            $this->vue->acces_refuse("Accès réservé aux administrateurs.", false);
            return false;
        }

        return true;
    }

    private function jetonValide(): bool
    {
        $jeton_post = (string) ($_POST['csrf_token'] ?? '');
        $jeton_session = (string) ($_SESSION['csrf_token'] ?? '');

        return $jeton_post !== '' && $jeton_session !== ''
            && hash_equals($jeton_session, $jeton_post);
    }

    public function commerces(): void
    {
        if (!$this->verifierAdmin()) {
            return;
        }

        // Le message vient d'une liste fermée : on n'affiche jamais le texte de l'URL
        $messages = [
            'valide' => ['success', "Le commerce a été accepté. Il peut maintenant se connecter et publier des offres."],
            'refuse' => ['success', "Le commerce a été refusé."],
            'deja'   => ['warning', "Ce commerce a déjà été traité ou n'existe pas."]
        ];
        $cle = (string) ($_GET['msg'] ?? '');
        $message = $messages[$cle] ?? null;

        $this->vue->commerces(
            $this->modele->getCommercantsEnAttente(),
            $this->modele->getDernieresDecisions(),
            $message
        );
    }

    public function decider(): void
    {
        if (!$this->verifierAdmin()) {
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?module=admin&action=commerces');
            exit;
        }

        if (!$this->jetonValide()) {
            http_response_code(403);
            $this->vue->acces_refuse("Erreur de sécurité, réessayez.", false);
            return;
        }

        $id = filter_var($_POST['id_commercant'] ?? null, FILTER_VALIDATE_INT);
        $decision = (string) ($_POST['decision'] ?? '');

        if ($id === false || $id === null || !in_array($decision, ['valide', 'refuse'], true)) {
            http_response_code(400);
            $this->vue->acces_refuse("Demande invalide.", false);
            return;
        }

        $reussi = $this->modele->decider($id, $decision, (int) $_SESSION['id']);

        header('Location: index.php?module=admin&action=commerces&msg=' . ($reussi ? $decision : 'deja'));
        exit;
    }

    public function action_inconnue(): void
    {
        $this->vue->acces_refuse("Action inconnue.", false);
    }

    public function print_content(): string
    {
        return $this->vue->close_buffer();
    }
}
