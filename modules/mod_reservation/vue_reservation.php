<?php

declare(strict_types=1);

if (!defined('APP_SECURE')) {
    die('Accès interdit.');
}

require_once __DIR__ . '/../../vue_generique.php';
require_once __DIR__ . '/../../composants/menu_nav/comp_menu_nav.php';

class Vue_reservation extends Vue_Generique
{
    public function __construct()
    {
        parent::__construct();
    }

    private function ouvrir_cadre_mobile(): string
    {
        return '
    <div class="page-mobile">
        <div class="cadre-mobile">
            <div class="contenu-mobile"
                 style="padding:24px 22px 18px">';
    }

    private function fermer_cadre_mobile(): string
    {
        $menu = new Comp_menu_nav();

        return '
                </div>
                ' . $menu->affiche() . '
            </div>
        </div>';
    }

    /**
     * @param array<string, mixed> $r
     */
    public function confirmation(array $r): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '
        <div class="alert alert-success">Votre panier est réservé !</div>
        <p>' . e((string) ($r['nom_produit'] ?? '')) . ' – ' . e((string) ($r['nom_commerce'] ?? '')) . ', ' . e((string) ($r['adresse'] ?? '')) . '<br>
           Pensez à passer le récupérer entre ' . e((string) ($r['heure_debut_retrait'] ?? '')) . ' et ' . e((string) ($r['heure_limite_retrait'] ?? '')) . '.</p>
        <div style="background:var(--c-surface); border-radius:14px; padding:14px; text-align:center; margin-bottom:12px;">
            <small>Votre code de retrait</small><br>
            <strong class="text-gachi" style="font-size:1.6rem; letter-spacing:2px;">' . e((string) ($r['code_retrait'] ?? '')) . '</strong>
        </div>
        <a href="index.php?module=offre&action=liste">Retour aux offres</a>';

        echo $this->fermer_cadre_mobile();
    }

    public function achat($codes) {

        echo $this->ouvrir_cadre_mobile();

        echo '
            <h2 class="fw-bold mb-4">
                Achat confirmé
            </h2>

            <div class="alert alert-success rounded-4">
                Votre paiement a été validé.
            </div>

            <p class="text-muted">
                Présentez votre code de retrait
                au commerçant correspondant.
            </p>
        ';

        foreach ($codes as $c) {

            echo '
                <article class="bg-white rounded-4 shadow-sm p-3 mb-3">

                    <h3 class="h5 fw-bold">
                        ' . e($c['nom_commerce']) . '
                    </h3>

                    <div class="text-center mt-3">

                        <p class="text-muted mb-1">
                            Code de retrait
                        </p>

                        <strong class="fs-2 text-gachi">
                            ' . e($c['code_retrait']) . '
                        </strong>

                    </div>

                </article>';
        }

        echo '
            <a class="btn btn-gachi w-100 mt-auto"
               href="index.php?module=offre&amp;action=liste">
                Retour aux offres
            </a>
        ';

        echo $this->fermer_cadre_mobile();
    }

    public function message(string $texte): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '<div class="alert alert-danger">' . e($texte) . '</div>';
        echo '<a href="index.php?module=offre&action=liste">Retour aux offres</a>';

        echo $this->fermer_cadre_mobile();
    }

    public function formulaire_retrait(string $erreur = ''): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '<h1 style="color:var(--c-brand-dark);">Valider un retrait</h1>';
        if ($erreur !== '') {
            echo '<div class="alert alert-danger">' . e($erreur) . '</div>';
        }
        echo '
        <form method="post" action="index.php?module=reservation&action=valider_retrait">
            <input type="text" name="code" placeholder="Code du client (ex. A7K-29)"
                   required maxlength="10" autocomplete="off"
                   style="width:100%; padding:14px; border-radius:10px; border:1px solid var(--c-border);">
            <button type="submit"
                    class="btn btn-gachi"
                    style="width:100%; margin-top:12px; padding:14px; border:0; border-radius:12px; font-weight:600;">
                Rechercher
            </button>
        </form>';

        echo $this->fermer_cadre_mobile();
    }

    /**
     * @param array<string, mixed> $r
     */
    public function carte_retrait(array $r): void
    {
        $prenom = (string) ($r['prenom'] ?? '');
        $heure  = date('H\hi', (int) strtotime((string) ($r['heure_limite_retrait'] ?? '00:00')));

        echo $this->ouvrir_cadre_mobile();

        echo '<h1 style="color:var(--c-brand-dark);">Valider un retrait</h1>

        <div style="display:flex; align-items:center; gap:12px; background:var(--c-surface); border-radius:14px; padding:14px; margin-bottom:12px;">
            <div class="text-gachi" style="width:44px; height:44px; border-radius:50%; background:var(--c-brand-soft); display:flex; align-items:center; justify-content:center; font-weight:700;">'
            . e(mb_strtoupper(mb_substr($prenom, 0, 1))) . '</div>
            <div style="flex-grow:1;">
                <strong>Client : ' . e($prenom) . '</strong><br>
                <small>' . e((string) ($r['nom_produit'] ?? 'Panier')) . ' · quantité ' . (int) $r['quantite'] . '</small>
            </div>
            <span class="stock-offre" style="padding:6px 12px; border-radius:20px; font-weight:600;">' . e($heure) . '</span>
        </div>

        <div class="stock-offre" style="padding:12px; border-radius:10px;">
            ● Vérifiez le code avant de remettre le panier
        </div>

        <div style="margin-top:auto; display:flex; flex-direction:column; gap:12px;">
            <a href="index.php?module=reservation&action=valider_retrait"
               class="btn btn-outline-gachi"
               style="text-align:center; padding:14px; border:2px solid var(--c-brand); border-radius:12px; font-weight:600; text-decoration:none;">
                Saisir un autre code
            </a>
            <form method="post" action="index.php?module=reservation&action=confirmer_retrait">
                <input type="hidden" name="id_reservation" value="' . (int) $r['id_reservation'] . '">
                <button type="submit"
                        class="btn btn-gachi"
                        style="width:100%; padding:14px; border:0; border-radius:12px; font-weight:600;">
                    Valider le retrait
                </button>
            </form>
        </div>';

        echo $this->fermer_cadre_mobile();
    }

    public function retrait_valide(array $r = []): void
    {
        $prenom = (string) ($r['prenom'] ?? '');
        $produit = (string) ($r['nom_produit'] ?? 'Panier');

        echo $this->ouvrir_cadre_mobile();

        echo '<h1 style="color:var(--c-brand-dark);">Valider un retrait</h1>';
        echo '<div class="alert alert-success">Retrait validé !'
            . ($prenom !== '' ? ' ' . e($produit) . ' remis à ' . e($prenom) . '.' : '')
            . '</div>';
        echo '
    <a href="index.php?module=reservation&action=valider_retrait"
       class="btn btn-gachi"
       style="text-align:center; padding:14px; border-radius:12px; font-weight:600; text-decoration:none;">
        Valider un autre retrait
    </a>';

        echo $this->fermer_cadre_mobile();
    }
    public function historique(array $ventes, int $totalQuantite, float $totalMontant): void
    {
        echo $this->ouvrir_cadre_mobile();

        echo '<h1 style="color:var(--c-brand-dark); font-size:1.7rem; margin-bottom:16px;">Historique ventes</h1>';

        echo '<div style="background:var(--c-surface); border-radius:16px; padding:18px; margin-bottom:14px;">
        <div class="text-muted" style="margin-bottom:12px;">Commandes terminées</div>';

        if (empty($ventes)) {
            echo '<p class="text-muted" style="margin:0;">Aucune vente pour le moment.</p>';
        }

        foreach ($ventes as $v) {
            echo '
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; padding:8px 0;">
            <strong style="color:var(--c-brand-dark);">' . e((string) $v['nom_produit']) . ' '
                . number_format((float) $v['prix'], 2, ',', ' ') . '€</strong>
            <span class="text-gachi" style="white-space:nowrap; background:var(--c-brand-soft); padding:6px 14px; border-radius:20px; font-weight:600; font-size:0.85rem;">
                Récupéré x' . (int) $v['quantite_vendue'] . '
            </span>
        </div>';
        }

        echo '</div>';

        echo '
    <div style="display:flex; gap:12px;">
        <div style="flex:1; background:var(--c-surface); border-radius:16px; padding:16px;">
            <div class="text-muted" style="font-size:0.9rem;">Quantités vendues</div>
            <div class="text-gachi" style="font-size:2rem; font-weight:700;">' . $totalQuantite . '</div>
        </div>
        <div style="flex:1; background:var(--c-surface); border-radius:16px; padding:16px;">
            <div class="text-muted" style="font-size:0.9rem;">Total des ventes</div>
            <div class="text-gachi" style="font-size:2rem; font-weight:700;">' . number_format($totalMontant, 2, ',', ' ') . ' €</div>
        </div>
    </div>';

        echo $this->fermer_cadre_mobile();
    }

    private function avis($r) {

        if ($r['note'] !== null) {

            echo '
        <p class="mt-3 mb-1">
            Mon avis · ' . (int) $r['note'] . '/5 ★
        </p>

        <p class="text-break">
            ' . e($r['commentaire']) . '
        </p>';

            return;
        }

        echo '
        <details class="mt-3">
    
            <summary class="text-gachi fw-semibold">
                Donner mon avis
            </summary>
    
            <form method="post"
                  action="index.php?module=reservation&amp;action=publier_avis">
    
                <input type="hidden"
                       name="id_reservation"
                       value="' . (int) $r['id_reservation'] . '">
    
                <input type="hidden"
                       name="csrf_token"
                       value="' . e($_SESSION['csrf_token']) . '">
    
                <label class="d-block mt-2">
    
                    Note
    
                    <select class="form-select" name="note" required>
    
                        <option value="">Choisir une note</option>
                        <option value="1">★ 1/5</option>
                        <option value="2">★★ 2/5</option>
                        <option value="3">★★★ 3/5</option>
                        <option value="4">★★★★ 4/5</option>
                        <option value="5">★★★★★ 5/5</option>
    
                    </select>
    
                </label>
    
                <label class="d-block my-2">
    
                    Commentaire (facultatif)
    
                    <textarea class="form-control"
                              name="commentaire"
                              rows="3"></textarea>
    
                </label>
    
                <button type="submit"
                        class="btn btn-gachi w-100">
    
                    Publier mon avis
    
                </button>
    
            </form>
    
        </details>';
    }

    public function liste($reservations, $historique) {

        echo $this->ouvrir_cadre_mobile();

        echo '
    <h2 class="fw-bold mb-4">
        Mes réservations
    </h2>';

        if (empty($reservations)) {

            echo '
        <p class="text-center text-muted mt-5">
            Aucune réservation en cours.
        </p>';
        }

        foreach ($reservations as $produits) {

            $r = $produits[0];

            echo '
        <section class="bg-white rounded-4 shadow-sm p-3 mb-4">

            <div class="d-flex justify-content-between
                        align-items-center mb-2">

                <h3 class="h5 fw-bold mb-0">
                    ' . e($r['nom_commerce']) . '
                </h3>

                <span class="badge rounded-pill bg-gachi">
                    À récupérer
                </span>

            </div>

            <p class="text-muted small mb-3">
                ' . e($r['adresse']) . '
            </p>';

            $total = 0;

            foreach ($produits as $p) {

                $montant = $p['quantite'] * $p['prix'];

                $total += $montant;

                echo '
            <div class="border-top py-3">

                <div class="d-flex justify-content-between">

                    <strong>
                        ' . (int) $p['quantite'] . ' ×
                        ' . e($p['produit']) . '
                    </strong>

                    <strong class="text-gachi">
                        ' . number_format($montant, 2, ',', ' ') . ' €
                    </strong>

                </div>';

                if ($p['heure_debut_retrait']
                    && $p['heure_limite_retrait']) {

                    $debut = strtotime($p['heure_debut_retrait']);
                    $fin = strtotime($p['heure_limite_retrait']);

                    $date = date('d/m/Y', $debut);
                    $heureDebut = date('H:i', $debut);
                    $heureFin = date('H:i', $fin);

                    if (date('Y-m-d', $debut) !== date('Y-m-d', $fin)) {
                        $heureFin = date('d/m/Y H:i', $fin);
                    }

                    echo '
                <div class="small text-muted mt-2">
                    Retrait le ' . $date . '<br>
                    De ' . $heureDebut . ' à ' . $heureFin . '
                </div>';
                }

                echo '</div>';
            }

            echo '
            <div class="d-flex justify-content-between
                        border-top pt-3 mb-3">
        
                <strong>Total payé</strong>
        
                <strong class="text-gachi fs-5">
                    ' . number_format($total, 2, ',', ' ') . ' €
                </strong>
        
            </div>
        
            <div class="text-center rounded-4 p-3"
                 style="background:var(--c-brand-soft);">
        
                <small class="text-gachi">
                    Code de retrait
                </small>
        
                <br>
        
                <strong class="fs-3 text-gachi">
                    ' . e($r['code_retrait']) . '
                </strong>
        
            </div>
        
            <p class="small text-muted text-center mt-3 mb-0">
                Présentez ce code au commerçant.
            </p>
        
        </section>';
        }

        $ouvert = isset($_GET['avis']) ? 'open' : '';

        echo '
        <details id="historique" ' . $ouvert . '
                 class="bg-white rounded-4 shadow-sm p-3 mb-3 flex-shrink-0">
        
            <summary class="fw-semibold text-gachi">
                Historique des réservations (' . count($historique) . ')
            </summary>';

                if (empty($historique)) {

                    echo '
                    <p class="mt-3 mb-0">
                        Aucune commande récupérée.
                    </p>';
                }

        foreach ($historique as $produits) {

            $r = $produits[0];

            $date = date('d/m/Y', strtotime($r['date_reservation']));

            $total = 0;

            echo '
    <section class="border-top mt-3 pt-3">

        <h3 class="h6 fw-bold">
            ' . e($r['nom_commerce']) . '
        </h3>

        <p class="small">
            Réservée le ' . $date . ' · Récupérée
        </p>';

            foreach ($produits as $p) {

                $montant = $p['quantite'] * $p['prix'];

                $total += $montant;

                echo '
                <div class="d-flex justify-content-between gap-2 mb-2">
        
                    <span>
                        ' . (int) $p['quantite'] . ' ×
                        ' . e($p['produit']) . '
                    </span>
        
                    <span class="text-nowrap">
                        ' . number_format($montant, 2, ',', ' ') . ' €
                    </span>
        
                </div>';
                    }

            echo '
            <strong class="text-gachi">
                Total payé
                ' . number_format($total, 2, ',', ' ') . ' €
            </strong>';

            $this->avis($r);

            echo '</section>';
                }

        echo '</details>';

        echo $this->fermer_cadre_mobile();
    }
}