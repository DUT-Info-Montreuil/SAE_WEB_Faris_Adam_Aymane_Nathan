ALTER TABLE reservation RENAME TO ancienne_reservation;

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

INSERT INTO reservation (
    id_reservation,
    date_reservation,
    quantite,
    code_retrait,
    prix_unitaire,
    statut,
    id_habitant,
    id_offre,
    id_commercant
)
SELECT
    r.id_reservation,
    r.date_reservation,
    r.quantite,
    r.code_retrait,
    r.prix_unitaire,
    r.statut,
    r.id_habitant,
    r.id_offre,
    o.id_commercant
FROM ancienne_reservation r
         LEFT JOIN offre o ON o.id_offre = r.id_offre;

DROP TABLE ancienne_reservation;