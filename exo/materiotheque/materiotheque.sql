CREATE DATABASE materiotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE materiotheque;

CREATE TABLE equipement (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('ordinateur', 'videoprojecteur', 'micro') NOT NULL,
    reference VARCHAR(20) NOT NULL UNIQUE,
    libelle VARCHAR(100) NOT NULL,
    disponible BOOLEAN NOT NULL DEFAULT TRUE,
    os VARCHAR(30) NULL,
    lumens INT UNSIGNED NULL,
    sans_fil BOOLEAN NULL
);

CREATE TABLE emprunteur (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE
);

CREATE TABLE pret (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    equipement_id INT UNSIGNED NOT NULL,
    emprunteur_id INT UNSIGNED NOT NULL,
    retour_prevu DATE NOT NULL,
    rendu_le DATE NULL,
    FOREIGN KEY (equipement_id) REFERENCES equipement (id),
    FOREIGN KEY (emprunteur_id) REFERENCES emprunteur (id)
);

INSERT INTO equipement (type, reference, libelle, os, lumens, sans_fil) VALUES
    ('ordinateur', 'PC-01', 'Portable Dell', 'Linux', NULL, NULL),
    ('ordinateur', 'PC-02', 'MacBook Air', 'macOS', NULL, NULL),
    ('videoprojecteur', 'VP-03', 'Epson EB', NULL, 3300, NULL),
    ('micro', 'MIC-07', 'Shure SM58', NULL, NULL, FALSE);

INSERT INTO emprunteur (nom, email) VALUES
    ('Léa Martin', 'lea.martin@campus.fr'),
    ('Tom Durand', 'tom.durand@campus.fr');
