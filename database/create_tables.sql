USE touche_pas_au_klaxon;

-- ==========================================
-- Table des employés
-- ==========================================

CREATE TABLE IF NOT EXISTS employes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('utilisateur', 'admin')
        NOT NULL DEFAULT 'utilisateur'
) ENGINE=InnoDB;

-- ==========================================
-- Table des agences
-- ==========================================

CREATE TABLE IF NOT EXISTS agences (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ville VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ==========================================
-- Table des trajets
-- ==========================================

CREATE TABLE IF NOT EXISTS trajets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employe_id INT UNSIGNED NOT NULL,
    agence_depart_id INT UNSIGNED NOT NULL,
    agence_arrivee_id INT UNSIGNED NOT NULL,
    date_depart DATETIME NOT NULL,
    date_arrivee DATETIME NOT NULL,
    places_totales INT UNSIGNED NOT NULL,
    places_disponibles INT UNSIGNED NOT NULL,

    CONSTRAINT fk_trajet_employe
        FOREIGN KEY (employe_id)
        REFERENCES employes(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_trajet_depart
        FOREIGN KEY (agence_depart_id)
        REFERENCES agences(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_trajet_arrivee
        FOREIGN KEY (agence_arrivee_id)
        REFERENCES agences(id)
        ON DELETE RESTRICT,

    CONSTRAINT chk_agences
        CHECK (agence_depart_id <> agence_arrivee_id),

    CONSTRAINT chk_dates
        CHECK (date_arrivee > date_depart),

    CONSTRAINT chk_places_totales
        CHECK (places_totales > 0),

    CONSTRAINT chk_places_disponibles
        CHECK (places_disponibles <= places_totales),

    INDEX idx_date_depart (date_depart)

) ENGINE=InnoDB;

SHOW TABLES;