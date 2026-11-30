-- =========================================================
-- Trouve1Stage - Base de données du Sprint 1
-- Tables utilisées : Code_NAF, Entreprise, Utilisateur
-- Importer ce fichier dans MySQL (phpMyAdmin ou terminal).
-- =========================================================

CREATE DATABASE IF NOT EXISTS trouve1stage
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE trouve1stage;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS Utilisateur;
DROP TABLE IF EXISTS Entreprise;
DROP TABLE IF EXISTS Code_NAF;
SET FOREIGN_KEY_CHECKS = 1;

-- Référentiel des codes NAF utilisés dans le formulaire entreprise.
CREATE TABLE Code_NAF (
    Code VARCHAR(50) PRIMARY KEY,
    Libellé VARCHAR(200) NOT NULL
) ENGINE=InnoDB;

-- Une entreprise peut être liée à un compte utilisateur responsable.
CREATE TABLE Entreprise (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    SIREN BIGINT NOT NULL UNIQUE,
    Siège VARCHAR(100) NOT NULL,
    Code_Postal VARCHAR(10) NOT NULL,
    Code_NAF VARCHAR(50) NOT NULL,
    Lien_Gmaps VARCHAR(255) NULL,
    Email VARCHAR(100) NULL,
    Lien_Page_Carrière VARCHAR(255) NULL,
    Téléphone VARCHAR(20) NULL,
    Site VARCHAR(255) NULL,
    Affichable BOOLEAN NOT NULL DEFAULT TRUE,
    Est_Active BOOLEAN NOT NULL DEFAULT TRUE,
    Code VARCHAR(50) NOT NULL,
    CONSTRAINT fk_entreprise_code_naf
        FOREIGN KEY (Code) REFERENCES Code_NAF(Code)
) ENGINE=InnoDB;

-- Les mots de passe sont stockés sous forme de hash (VARCHAR(255)).
-- ID_1 est conservé pour respecter le MCD, mais sa relation vers Offre
-- sera ajoutée lorsque la table Offre sera créée dans un prochain sprint.
CREATE TABLE Utilisateur (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    MDP VARCHAR(255) NOT NULL,
    StatutCompte VARCHAR(50) DEFAULT 'Actif',
    ADMIN BOOLEAN NOT NULL DEFAULT FALSE,
    Nom VARCHAR(50) NULL,
    Prénom VARCHAR(50) NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Date_Inscription DATE NOT NULL,
    Est_Entreprise BOOLEAN NOT NULL DEFAULT FALSE,
    ID_1 INT NULL,
    ID_2 INT NULL,
    CONSTRAINT fk_utilisateur_entreprise
        FOREIGN KEY (ID_2) REFERENCES Entreprise(ID)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- Quelques codes NAF d'exemple pour tester le formulaire.
-- Tu pourras compléter cette liste avec le référentiel officiel.
INSERT INTO Code_NAF (Code, Libellé) VALUES
('62.01Z', 'Programmation informatique'),
('62.02A', 'Conseil en systèmes et logiciels informatiques'),
('62.09Z', 'Autres activités informatiques'),
('63.11Z', 'Traitement de données, hébergement et activités connexes'),
('70.22Z', 'Conseil pour les affaires et autres conseils de gestion'),
('78.10Z', 'Activités des agences de placement de main-d’œuvre');
