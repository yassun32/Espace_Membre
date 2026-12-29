
DROP DATABASE IF EXISTS espace_membre;

CREATE DATABASE espace_membre;
-- CHARACTER SET utf8mb4 identifiant de type d' ecreteur
-- COLLATE utf8mb4_unicode_ci;

USE espace_membre;

-- Table des formations
CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

-- Table des membres
CREATE TABLE membres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_formation INT NOT NULL,

    CONSTRAINT fk_membre_formation
    FOREIGN KEY (id_formation)
    REFERENCES formations(id)
);

-- Table des connexions
CREATE TABLE connexions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_membre INT NOT NULL,
    date_connexion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_connexion_membre
    FOREIGN KEY (id_membre)
    REFERENCES membres(id)
);