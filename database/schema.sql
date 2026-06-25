SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS trajets;
DROP TABLE IF EXISTS agences;
DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_utilisateurs_nom (nom, prenom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE agences (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ville VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE trajets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    agence_depart_id BIGINT UNSIGNED NOT NULL,
    agence_arrivee_id BIGINT UNSIGNED NOT NULL,
    date_depart DATETIME NOT NULL,
    date_arrivee DATETIME NOT NULL,
    places_totales TINYINT UNSIGNED NOT NULL,
    places_disponibles TINYINT UNSIGNED NOT NULL,
    utilisateur_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_trajets_depart FOREIGN KEY (agence_depart_id) REFERENCES agences(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_trajets_arrivee FOREIGN KEY (agence_arrivee_id) REFERENCES agences(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_trajets_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_trajets_agences CHECK (agence_depart_id <> agence_arrivee_id),
    CONSTRAINT chk_trajets_dates CHECK (date_arrivee > date_depart),
    CONSTRAINT chk_trajets_places_totales CHECK (places_totales > 0),
    CONSTRAINT chk_trajets_places_disponibles CHECK (places_disponibles <= places_totales),
    INDEX idx_trajets_disponibles (date_depart, places_disponibles),
    INDEX idx_trajets_utilisateur (utilisateur_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
