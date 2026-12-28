DROP TABLE IF EXISTS ligne_achat;
DROP TABLE IF EXISTS signalement;
DROP TABLE IF EXISTS annoncer;
DROP TABLE IF EXISTS notification;
DROP TABLE IF EXISTS avis;
DROP TABLE IF EXISTS favori;
DROP TABLE IF EXISTS reservation;
DROP TABLE IF EXISTS offre;
DROP TABLE IF EXISTS commercant;
DROP TABLE IF EXISTS habitant;
DROP TABLE IF EXISTS administrateur;

CREATE TABLE administrateur (
    id_admin          INTEGER PRIMARY KEY AUTOINCREMENT,
    nom               TEXT NOT NULL,
    email             TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL
);

CREATE TABLE habitant (
    id_habitant       INTEGER PRIMARY KEY AUTOINCREMENT,
    nom               TEXT NOT NULL,
    prenom            TEXT NOT NULL,
    email             TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL,
    allergenes        TEXT DEFAULT NULL,
    statut_compte     TEXT NOT NULL DEFAULT 'actif' CHECK (statut_compte IN ('actif', 'suspendu'))
);

CREATE TABLE commercant (
    id_commercant      INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_commerce       TEXT NOT NULL,
    description        TEXT,
    adresse            TEXT NOT NULL,
    horaires_habituels TEXT,
    latitude           REAL CHECK (latitude  BETWEEN -90  AND 90),
    longitude          REAL CHECK (longitude BETWEEN -180 AND 180),
    email              TEXT NOT NULL UNIQUE,
    mot_de_passe_hash  TEXT NOT NULL,
    statut_validation  TEXT NOT NULL DEFAULT 'en_attente' CHECK (statut_validation IN ('en_attente', 'valide', 'refuse')),
    date_validation    TEXT,
    statut_compte      TEXT NOT NULL DEFAULT 'actif' CHECK (statut_compte IN ('actif', 'suspendu')),
    id_admin           INTEGER REFERENCES administrateur(id_admin) ON DELETE SET NULL
);

CREATE TABLE offre (
    id_offre             INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_produit          TEXT NOT NULL,
    categorie            TEXT,
    description          TEXT,
    prix                 REAL NOT NULL CHECK (prix >= 0),
    prix_initial         REAL CHECK (prix_initial IS NULL OR prix_initial >= prix),
    quantite_disponible  INTEGER NOT NULL CHECK (quantite_disponible >= 0),
    heure_debut_retrait  TEXT NOT NULL,
    heure_limite_retrait TEXT NOT NULL,
    id_commercant        INTEGER NOT NULL REFERENCES commercant(id_commercant) ON DELETE CASCADE
);

CREATE TABLE reservation (
                             id_reservation INTEGER PRIMARY KEY AUTOINCREMENT,
                             date_reservation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                             quantite INTEGER NOT NULL DEFAULT 1 CHECK (quantite > 0),
                             code_retrait TEXT UNIQUE,
                             prix_unitaire REAL NOT NULL DEFAULT 0 CHECK (prix_unitaire >= 0),

                             statut TEXT NOT NULL DEFAULT 'en_cours'
                                 CHECK (statut IN ('en_cours', 'recuperee', 'annulee')),

                             id_habitant INTEGER NOT NULL
                                 REFERENCES habitant(id_habitant) ON DELETE CASCADE,

                             id_offre INTEGER
                                 REFERENCES offre(id_offre) ON DELETE CASCADE,

                             reference_achat TEXT,

                             id_commercant INTEGER
                                 REFERENCES commercant(id_commercant),

                             UNIQUE (reference_achat, id_commercant),

                             CHECK (
                                 id_offre IS NOT NULL
                                     OR (
                                     reference_achat IS NOT NULL
                                         AND id_commercant IS NOT NULL
                                     )
                                 )
);

CREATE TABLE avis (
    id_avis INTEGER PRIMARY KEY AUTOINCREMENT,
    note INTEGER NOT NULL CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT,
    date_avis TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    id_habitant INTEGER NOT NULL
    REFERENCES habitant(id_habitant) ON DELETE CASCADE,

    id_commercant INTEGER NOT NULL
    REFERENCES commercant(id_commercant) ON DELETE CASCADE,

    id_reservation INTEGER
        REFERENCES reservation(id_reservation) ON DELETE SET NULL
);

CREATE UNIQUE INDEX avis_reservation ON avis(id_reservation);

CREATE TABLE favori (
    id_habitant   INTEGER NOT NULL REFERENCES habitant(id_habitant) ON DELETE CASCADE,
    id_commercant INTEGER NOT NULL REFERENCES commercant(id_commercant) ON DELETE CASCADE,
    PRIMARY KEY (id_habitant, id_commercant)
);

CREATE TABLE notification (
    id_notification INTEGER PRIMARY KEY AUTOINCREMENT,
    message         TEXT NOT NULL,
    date            TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_habitant     INTEGER NOT NULL REFERENCES habitant(id_habitant) ON DELETE CASCADE
);

CREATE TABLE annoncer (
    id_notification INTEGER NOT NULL REFERENCES notification(id_notification) ON DELETE CASCADE,
    id_offre        INTEGER NOT NULL REFERENCES offre(id_offre) ON DELETE CASCADE,
    PRIMARY KEY (id_notification, id_offre)
);

CREATE TABLE signalement (
    id_signalement   INTEGER PRIMARY KEY AUTOINCREMENT,
    motif            TEXT NOT NULL,
    date_signalement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut           TEXT NOT NULL DEFAULT 'en_attente' CHECK (statut IN ('en_attente', 'traite')),
    id_habitant      INTEGER NOT NULL REFERENCES habitant(id_habitant) ON DELETE CASCADE,
    id_offre         INTEGER NOT NULL REFERENCES offre(id_offre) ON DELETE CASCADE,
    id_admin         INTEGER REFERENCES administrateur(id_admin) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS ligne_achat (
    reference TEXT NOT NULL,
    id_habitant INTEGER NOT NULL REFERENCES habitant(id_habitant),
    id_offre INTEGER NOT NULL,
    id_commercant INTEGER NOT NULL,
    nom_produit TEXT NOT NULL,
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    prix_centimes INTEGER NOT NULL CHECK (prix_centimes >= 0),
    date_achat TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (reference, id_offre)
);
