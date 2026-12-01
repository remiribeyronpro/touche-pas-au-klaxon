USE touche_pas_au_klaxon;

-- ==========================================
-- Création des trajets de démonstration
-- ==========================================

INSERT INTO trajets (
    employe_id,
    agence_depart_id,
    agence_arrivee_id,
    date_depart,
    date_arrivee,
    places_totales,
    places_disponibles
)
VALUES

-- Trajets futurs avec des places disponibles

(1, 1, 2,
    TIMESTAMP(CURDATE() + INTERVAL 1 DAY, '08:00:00'),
    TIMESTAMP(CURDATE() + INTERVAL 1 DAY, '13:00:00'),
    4, 3),

(2, 4, 9,
    TIMESTAMP(CURDATE() + INTERVAL 2 DAY, '09:00:00'),
    TIMESTAMP(CURDATE() + INTERVAL 2 DAY, '12:00:00'),
    4, 2),

(3, 3, 5,
    TIMESTAMP(CURDATE() + INTERVAL 3 DAY, '07:30:00'),
    TIMESTAMP(CURDATE() + INTERVAL 3 DAY, '10:00:00'),
    3, 1),

(1, 2, 8,
    TIMESTAMP(CURDATE() + INTERVAL 4 DAY, '10:00:00'),
    TIMESTAMP(CURDATE() + INTERVAL 4 DAY, '13:30:00'),
    4, 2),

(5, 6, 11,
    TIMESTAMP(CURDATE() + INTERVAL 5 DAY, '08:00:00'),
    TIMESTAMP(CURDATE() + INTERVAL 5 DAY, '10:00:00'),
    3, 2),

(6, 1, 10,
    TIMESTAMP(CURDATE() + INTERVAL 6 DAY, '14:00:00'),
    TIMESTAMP(CURDATE() + INTERVAL 6 DAY, '17:00:00'),
    4, 3),

(7, 7, 12,
    TIMESTAMP(CURDATE() + INTERVAL 7 DAY, '09:00:00'),
    TIMESTAMP(CURDATE() + INTERVAL 7 DAY, '13:00:00'),
    4, 1),

(8, 9, 4,
    TIMESTAMP(CURDATE() + INTERVAL 8 DAY, '07:00:00'),
    TIMESTAMP(CURDATE() + INTERVAL 8 DAY, '10:00:00'),
    3, 2),

-- Trajet complet : ne doit pas apparaître à l'accueil

(9, 1, 3,
    TIMESTAMP(CURDATE() + INTERVAL 9 DAY, '08:00:00'),
    TIMESTAMP(CURDATE() + INTERVAL 9 DAY, '16:00:00'),
    4, 0),

-- Trajet passé : ne doit pas apparaître à l'accueil

(10, 2, 1,
    TIMESTAMP(CURDATE() - INTERVAL 2 DAY, '08:00:00'),
    TIMESTAMP(CURDATE() - INTERVAL 2 DAY, '13:00:00'),
    4, 2);

-- ==========================================
-- Vérification du nombre total de trajets
-- ==========================================

SELECT COUNT(*) AS nombre_trajets
FROM trajets;

-- ==========================================
-- Vérification des trajets visibles à l'accueil
-- ==========================================

SELECT
    t.id,
    ad.ville AS depart,
    t.date_depart,
    aa.ville AS destination,
    t.date_arrivee,
    t.places_disponibles
FROM trajets t
INNER JOIN agences ad
    ON t.agence_depart_id = ad.id
INNER JOIN agences aa
    ON t.agence_arrivee_id = aa.id
WHERE t.date_depart > NOW()
    AND t.places_disponibles > 0
ORDER BY t.date_depart ASC;