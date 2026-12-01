USE touche_pas_au_klaxon;

-- Importation des agences fournies en annexe

INSERT INTO agences (ville) VALUES
    ('Paris'),
    ('Lyon'),
    ('Marseille'),
    ('Toulouse'),
    ('Nice'),
    ('Nantes'),
    ('Strasbourg'),
    ('Montpellier'),
    ('Bordeaux'),
    ('Lille'),
    ('Rennes'),
    ('Reims');

-- Vérification des données

SELECT * FROM agences;

SELECT COUNT(*) AS nombre_agences FROM agences;