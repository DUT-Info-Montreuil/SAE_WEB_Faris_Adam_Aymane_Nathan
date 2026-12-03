$(function () {
    const formulaire = $('#form-recherche-offres');
    const resultats = $('#resultats-offres');
    const etat = $('#etat-recherche-offres');
    let requete;

    $('#categorie').on('change', function () {
        formulaire.trigger('submit');
    });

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
        }).done(function (donnees) {
            resultats.empty();

            if (donnees.offres.length === 0) {
                resultats.append(
                    $('<p class="text-muted">').text('Aucun panier disponible pour le moment.')
                );
            } else {
                const grille = $('<div class="row g-3">');

                donnees.offres.forEach(function (offre) {
                    const corps = $('<div class="card-body">');
                    const prix = Number(offre.prix).toLocaleString('fr-FR', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                    corps.append(
                        $('<h3 class="h5 card-title">').text(offre.nom_produit),
                        $('<p class="text-muted mb-1">').text(offre.nom_commerce),
                        $('<p class="prix mb-1">').text(prix + ' €'),
                        $('<p class="small mb-3">')
                            .text('Retrait : ' + offre.heure_debut_retrait + ' → ' + offre.heure_limite_retrait)
                            .append($('<br>'), 'Reste : ' + offre.quantite_disponible),
                        $('<a class="btn btn-success btn-sm">')
                            .attr('href', 'index.php?module=offre&action=detail&id=' + encodeURIComponent(offre.id_offre))
                            .text('Voir')
                    );

                    grille.append(
                        $('<div class="col-12 col-md-6 col-lg-4">')
                            .append($('<div class="card carte-offre h-100">').append(corps))
                    );
                });

                resultats.append(grille);
            }

            etat.text('');
        }).fail(function (xhr, statut) {
            if (statut !== 'abort') {
                etat.text('La recherche a échoué. Réessaie dans un instant.');
            }
        });
    });
});