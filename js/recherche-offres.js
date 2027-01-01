$(function () {

    const formulaire = $('#form-recherche-offres');
    const resultats = $('#resultats-offres');
    const etat = $('#etat-recherche-offres');

    let requete;

    if (!formulaire.length) {
        return;
    }

    const fiche = document.getElementById('fiche-offre');

    // Transformer la date au format français
    function dateFr(date) {
        return date.slice(8, 10) + '/' +
            date.slice(5, 7) + '/' +
            date.slice(0, 4);
    }

    // Transformer l'heure au format 18h00
    function heureFr(date) {
        return date.slice(11, 13) + 'h' +
            date.slice(14, 16);
    }

    // Préparer les informations de retrait
    function retrait(offre) {

        const debut = offre.heure_debut_retrait;
        const fin = offre.heure_limite_retrait;

        if (dateFr(debut) === dateFr(fin)) {
            return dateFr(debut) + ' · ' +
                heureFr(debut) + ' – ' +
                heureFr(fin);
        }

        return dateFr(debut) + ' à ' +
            heureFr(debut) + ' → ' +
            dateFr(fin) + ' à ' +
            heureFr(fin);
    }

    // Ouvrir la fenêtre de détail
    function ouvrirFiche(offre, prix) {

        $('#fiche-nom').text(offre.nom_produit);

        $('#fiche-prix').text(prix);

        $('#fiche-stock').text(
            'En stock : ' + offre.quantite_disponible
        );

        $('#fiche-description').text(
            offre.description || 'Aucune description renseignée.'
        );

        $('#fiche-retrait').text(retrait(offre));

        $('#fiche-commerce').text(offre.nom_commerce);

        $('#fiche-adresse').text(offre.adresse);

        $('#fiche-categorie').text(offre.categorie || '');

        $('#panier-id-offre').val(offre.id_offre);

        $('#favori-id-commercant').val(offre.id_commercant);

        fiche.showModal();
    }

    // Afficher les cartes sur l'accueil
    function afficherOffres(offres) {

        resultats.empty();

        // Mettre à jour la carte avec les mêmes offres
        if (window.majCarteOffres) {
            window.majCarteOffres(offres);
        }

        if (offres.length === 0) {
            resultats.text(
                'Aucune offre disponible pour cette recherche.'
            );
            return;
        }

        offres.forEach(function (offre) {

            const prix = Number(offre.prix)
                .toFixed(2)
                .replace('.', ',') + ' €';

            const carte = $('<article class="offre-accueil">');

            const bouton = $(
                '<button type="button" class="btn btn-outline-gachi">'
            ).text('Voir plus');

            bouton.on('click', function () {
                ouvrirFiche(offre, prix);
            });

            carte.append(

                $('<span class="tarif-offre">')
                    .text(prix),

                $('<h3>')
                    .text(offre.nom_produit),

                $('<p class="commerce-offre">')
                    .text(offre.nom_commerce),

                $('<p class="horaire-offre">')
                    .text('Retrait le ' + retrait(offre)),

                bouton
            );

            resultats.append(carte);
        });
    }

    // Fermer la fenêtre
    $('#fermer-fiche').on('click', function () {
        fiche.close();
    });

    // Afficher les offres au chargement de la page
    afficherOffres(JSON.parse(resultats.attr('data-offres')));

    // Filtre par catégorie
    $('#categorie').on('change', function () {
        formulaire.trigger('submit');
    });

    // Recherche avec Ajax
    formulaire.on('submit', function (event) {

        event.preventDefault();

        if (requete) {
            requete.abort();
        }

        etat.text('Recherche en cours…');

        requete = $.ajax({
            url: 'ajax.php',
            method: 'GET',
            dataType: 'json',
            data: formulaire.serialize()
        })

            .done(function (donnees) {

                afficherOffres(donnees.offres);

                etat.text('');
            })

            .fail(function (xhr, statut) {

                if (statut !== 'abort') {
                    etat.text('La recherche a échoué.');
                }
            });
    });
});