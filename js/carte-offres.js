// Carte OpenStreetMap des offres (bibliothèque Leaflet).
// recherche-offres.js appelle window.majCarteOffres(offres) à chaque affichage.
$(function () {

    const conteneur = document.getElementById('carte-offres');

    if (!conteneur) {
        return;
    }

    // Leaflet vient d'un CDN : sans Internet, on affiche un message simple
    if (typeof L === 'undefined') {
        conteneur.textContent = 'La carte est indisponible (connexion Internet requise).';
        window.majCarteOffres = function () {};
        return;
    }

    // Montreuil par défaut, quand aucun commerce n'a de position
    const centreParDefaut = [48.8617, 2.4411];

    const carte = L.map(conteneur).setView(centreParDefaut, 13);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(carte);

    const marqueurs = L.layerGroup().addTo(carte);

    // Une position est valable si ce sont deux nombres dans les bonnes limites
    function positionValide(offre) {

        if (offre.latitude === null || offre.latitude === undefined ||
            offre.longitude === null || offre.longitude === undefined) {
            return false;
        }

        const lat = Number(offre.latitude);
        const lng = Number(offre.longitude);

        return isFinite(lat) && isFinite(lng) &&
            lat >= -90 && lat <= 90 &&
            lng >= -180 && lng <= 180;
    }

    // Contenu de la bulle : construit avec .text(), jamais avec du HTML brut
    function contenuBulle(commerce) {

        const bulle = $('<div class="popup-carte">');

        bulle.append($('<strong>').text(commerce.nom));
        bulle.append($('<div>').text(commerce.adresse));

        commerce.offres.forEach(function (offre) {

            const prix = Number(offre.prix)
                .toFixed(2)
                .replace('.', ',') + ' €';

            bulle.append(
                $('<a>')
                    .attr('href', 'index.php?module=offre&action=detail&id=' +
                        encodeURIComponent(offre.id_offre))
                    .text(offre.nom_produit + ' – ' + prix)
            );
        });

        return bulle[0];
    }

    window.majCarteOffres = function (offres) {

        marqueurs.clearLayers();

        // Un seul marqueur par commerce, même s'il a plusieurs offres
        const parCommerce = {};

        offres.forEach(function (offre) {

            if (!positionValide(offre)) {
                return;
            }

            const cle = String(offre.id_commercant);

            if (!parCommerce[cle]) {
                parCommerce[cle] = {
                    nom: offre.nom_commerce,
                    adresse: offre.adresse,
                    lat: Number(offre.latitude),
                    lng: Number(offre.longitude),
                    offres: []
                };
            }

            parCommerce[cle].offres.push(offre);
        });

        const points = [];

        Object.keys(parCommerce).forEach(function (cle) {

            const commerce = parCommerce[cle];

            L.marker([commerce.lat, commerce.lng])
                .bindPopup(contenuBulle(commerce))
                .addTo(marqueurs);

            points.push([commerce.lat, commerce.lng]);
        });

        carte.invalidateSize();

        if (points.length === 0) {
            carte.setView(centreParDefaut, 13);
        } else if (points.length === 1) {
            carte.setView(points[0], 15);
        } else {
            carte.fitBounds(points, { padding: [30, 30], maxZoom: 15 });
        }
    };
});
