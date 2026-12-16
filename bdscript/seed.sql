INSERT INTO administrateur (nom, email, mot_de_passe_hash) VALUES
    ('Admin', 'admin@0gaspi.test', '$2y$10$KVrI1LvYjhAE4V9FEl1sd.7PXK3d4LhpDo5uuI55o4tOfrGAYoF8K');

INSERT INTO habitant (nom, prenom, email, mot_de_passe_hash, allergenes) VALUES
    ('Mercier', 'Thomas', 'thomas@test.fr', '$2y$10$KVrI1LvYjhAE4V9FEl1sd.7PXK3d4LhpDo5uuI55o4tOfrGAYoF8K', 'Arachides'),
    ('Durand', 'Lea',    'lea@test.fr',    '$2y$10$KVrI1LvYjhAE4V9FEl1sd.7PXK3d4LhpDo5uuI55o4tOfrGAYoF8K', NULL);

INSERT INTO commercant (nom_commerce, description, adresse, horaires_habituels, latitude, longitude, email, mot_de_passe_hash, statut_validation, date_validation, id_admin) VALUES
    ('Boulangerie de Sophie', 'Boulangerie de quartier', '12 rue des Lilas, Montreuil', '7h-19h', 48.8625, 2.4435, 'sophie@test.fr', '$2y$10$KVrI1LvYjhAE4V9FEl1sd.7PXK3d4LhpDo5uuI55o4tOfrGAYoF8K', 'valide', datetime('now'), 1),
    ('Primeur du marche', 'Fruits et legumes', '5 place du marche, Montreuil', '8h-20h', 48.8588, 2.4410, 'primeur@test.fr', '$2y$10$KVrI1LvYjhAE4V9FEl1sd.7PXK3d4LhpDo5uuI55o4tOfrGAYoF8K', 'en_attente', NULL, NULL);

INSERT INTO offre (nom_produit, description, prix, prix_initial, quantite_disponible, heure_debut_retrait, heure_limite_retrait, id_commercant) VALUES
    ('Panier viennoiseries', 'Croissants et pains au chocolat', 3.00, 7.00, 4, datetime('now', 'start of day', '+18 hours'), datetime('now', 'start of day', '+19 hours'), 1),
    ('Sandwichs', 'Sandwichs jambon-beurre', 2.50, 6.00, 2, datetime('now', 'start of day', '+18 hours'), datetime('now', 'start of day', '+19 hours'), 1),
    ('Panier epuise', 'Exemple sans stock', 2.00, 5.00, 0, datetime('now', 'start of day', '+18 hours'), datetime('now', 'start of day', '+19 hours'), 1);

INSERT INTO offre (nom_produit, categorie, description, prix, prix_initial, quantite_disponible, heure_debut_retrait, heure_limite_retrait, id_commercant) VALUES
    ('Panier fruits et legumes', 'Fruits et legumes', 'Fruits et legumes de saison', 3.50, 8.00, 3, datetime('now', 'start of day', '+18 hours'), datetime('now', 'start of day', '+19 hours'), 2);

UPDATE offre SET categorie = 'Boulangerie'
WHERE nom_produit = 'Panier viennoiseries';

UPDATE offre SET categorie = 'Restauration'
WHERE nom_produit = 'Sandwichs';

INSERT INTO reservation (quantite, prix_unitaire, code_retrait, id_habitant, id_offre)
VALUES (1, 3.00, 'A7K-29', 1, 1);
INSERT INTO favori (id_habitant, id_commercant) VALUES (1, 1);
