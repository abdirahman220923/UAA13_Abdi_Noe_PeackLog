-- PeackLog - installation initiale conforme au MPD valide.
-- Cible : MySQL 8.4 / InnoDB / utf8mb4. Executer avant 002_reference_data.sql.
-- Ce script n'est pas une migration et ne supprime aucune base existante.
-- CREATE DATABASE echoue volontairement si PeackLog existe deja : ne pas effacer
-- une base contenant des donnees pour reexecuter ce fichier.
CREATE DATABASE PeackLog CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE PeackLog;
SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE UTILISATEUR (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom_utilisateur VARCHAR(50) NOT NULL,
    prenom_utilisateur VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    mot_de_passe_hache VARCHAR(255) NOT NULL,
    date_naissance DATE NULL,
    poids_kg DECIMAL(5,2) NULL,
    taille_cm SMALLINT UNSIGNED NULL,
    role ENUM('sportif', 'administrateur') NOT NULL DEFAULT 'sportif',
    CONSTRAINT uq_utilisateur_email UNIQUE (email),
    CONSTRAINT ck_utilisateur_poids CHECK (poids_kg > 0),
    CONSTRAINT ck_utilisateur_taille CHECK (taille_cm > 0)
) ENGINE=InnoDB;

CREATE TABLE SPORT (
    id_sport INT AUTO_INCREMENT PRIMARY KEY,
    nom_sport VARCHAR(50) NOT NULL,
    CONSTRAINT uq_sport_nom UNIQUE (nom_sport)
) ENGINE=InnoDB;

CREATE TABLE PRATIQUER (
    id_utilisateur INT NOT NULL,
    id_sport INT NOT NULL,
    niveau ENUM('debutant', 'intermediaire', 'avance') NOT NULL,
    frequence_hebdomadaire TINYINT UNSIGNED NULL,
    PRIMARY KEY (id_utilisateur, id_sport),
    CONSTRAINT fk_pratiquer_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES UTILISATEUR (id_utilisateur) ON DELETE CASCADE,
    CONSTRAINT fk_pratiquer_sport FOREIGN KEY (id_sport)
        REFERENCES SPORT (id_sport) ON DELETE RESTRICT,
    CONSTRAINT ck_pratiquer_frequence CHECK (frequence_hebdomadaire BETWEEN 0 AND 21)
) ENGINE=InnoDB;

CREATE TABLE INDICATEUR (
    id_indicateur INT AUTO_INCREMENT PRIMARY KEY,
    nom_indicateur VARCHAR(80) NOT NULL,
    unite VARCHAR(20) NOT NULL,
    CONSTRAINT uq_indicateur_nom UNIQUE (nom_indicateur)
) ENGINE=InnoDB;

CREATE TABLE AUTORISER (
    id_sport INT NOT NULL,
    id_indicateur INT NOT NULL,
    PRIMARY KEY (id_sport, id_indicateur),
    CONSTRAINT fk_autoriser_sport FOREIGN KEY (id_sport)
        REFERENCES SPORT (id_sport) ON DELETE RESTRICT,
    CONSTRAINT fk_autoriser_indicateur FOREIGN KEY (id_indicateur)
        REFERENCES INDICATEUR (id_indicateur) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE OBJECTIF (
    id_objectif INT AUTO_INCREMENT PRIMARY KEY,
    intitule_objectif VARCHAR(150) NOT NULL,
    valeur_cible DECIMAL(10,2) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut_objectif ENUM('en_cours', 'atteint', 'echoue', 'abandonne')
        NOT NULL DEFAULT 'en_cours',
    id_utilisateur INT NOT NULL,
    id_sport INT NOT NULL,
    id_indicateur INT NOT NULL,
    INDEX idx_objectif_utilisateur_dates (id_utilisateur, date_debut, date_fin),
    CONSTRAINT fk_objectif_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES UTILISATEUR (id_utilisateur) ON DELETE CASCADE,
    -- Cette FK composee garantit aussi l'existence du sport et de l'indicateur.
    CONSTRAINT fk_objectif_autoriser FOREIGN KEY (id_sport, id_indicateur)
        REFERENCES AUTORISER (id_sport, id_indicateur) ON DELETE RESTRICT,
    CONSTRAINT ck_objectif_cible CHECK (valeur_cible > 0),
    CONSTRAINT ck_objectif_dates CHECK (date_fin >= date_debut)
) ENGINE=InnoDB;

CREATE TABLE MATERIEL (
    id_materiel INT AUTO_INCREMENT PRIMARY KEY,
    nom_materiel VARCHAR(100) NOT NULL,
    id_utilisateur INT NOT NULL,
    id_sport INT NOT NULL,
    CONSTRAINT fk_materiel_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES UTILISATEUR (id_utilisateur) ON DELETE CASCADE,
    CONSTRAINT fk_materiel_sport FOREIGN KEY (id_sport)
        REFERENCES SPORT (id_sport) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE COMPOSANT (
    id_composant INT AUTO_INCREMENT PRIMARY KEY,
    nom_composant VARCHAR(100) NOT NULL,
    id_materiel INT NULL,
    CONSTRAINT fk_composant_materiel FOREIGN KEY (id_materiel)
        REFERENCES MATERIEL (id_materiel) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE RAPPEL (
    id_rappel INT AUTO_INCREMENT PRIMARY KEY,
    titre_rappel VARCHAR(150) NOT NULL,
    date_echeance DATE NOT NULL,
    statut_rappel ENUM('a_venir', 'fait') NOT NULL DEFAULT 'a_venir',
    recurrence_rappel VARCHAR(50) NULL,
    id_utilisateur INT NOT NULL,
    id_sport INT NULL,
    id_materiel INT NULL,
    INDEX idx_rappel_utilisateur_echeance (id_utilisateur, date_echeance),
    CONSTRAINT fk_rappel_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES UTILISATEUR (id_utilisateur) ON DELETE CASCADE,
    CONSTRAINT fk_rappel_sport FOREIGN KEY (id_sport)
        REFERENCES SPORT (id_sport) ON DELETE SET NULL,
    CONSTRAINT fk_rappel_materiel FOREIGN KEY (id_materiel)
        REFERENCES MATERIEL (id_materiel) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ACTIVITE (
    id_activite INT AUTO_INCREMENT PRIMARY KEY,
    titre_activite VARCHAR(150) NOT NULL,
    date_activite DATETIME NOT NULL COMMENT 'Date et heure UTC',
    duree_min SMALLINT UNSIGNED NOT NULL,
    lieu_activite VARCHAR(150) NULL,
    notes_activite TEXT NULL,
    ressenti TINYINT UNSIGNED NULL,
    rpe TINYINT UNSIGNED NULL,
    id_utilisateur INT NOT NULL,
    id_sport INT NOT NULL,
    INDEX idx_activite_utilisateur_date (id_utilisateur, date_activite),
    INDEX idx_activite_utilisateur_sport_date (id_utilisateur, id_sport, date_activite),
    CONSTRAINT fk_activite_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES UTILISATEUR (id_utilisateur) ON DELETE CASCADE,
    CONSTRAINT fk_activite_sport FOREIGN KEY (id_sport)
        REFERENCES SPORT (id_sport) ON DELETE RESTRICT,
    CONSTRAINT ck_activite_duree CHECK (duree_min > 0),
    CONSTRAINT ck_activite_ressenti CHECK (ressenti BETWEEN 1 AND 5),
    CONSTRAINT ck_activite_rpe CHECK (rpe BETWEEN 1 AND 10)
) ENGINE=InnoDB;

CREATE TABLE UTILISER (
    id_materiel INT NOT NULL,
    id_activite INT NOT NULL,
    PRIMARY KEY (id_materiel, id_activite),
    CONSTRAINT fk_utiliser_materiel FOREIGN KEY (id_materiel)
        REFERENCES MATERIEL (id_materiel) ON DELETE RESTRICT,
    CONSTRAINT fk_utiliser_activite FOREIGN KEY (id_activite)
        REFERENCES ACTIVITE (id_activite) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE SORTIE_CYCLISME (
    id_sortie_cyclisme INT AUTO_INCREMENT PRIMARY KEY,
    distance_km DECIMAL(6,2) NOT NULL,
    denivele_m SMALLINT UNSIGNED NULL,
    vitesse_moyenne_kmh DECIMAL(5,2) NULL,
    fc_moyenne_bpm TINYINT UNSIGNED NULL,
    cadence_moyenne_rpm TINYINT UNSIGNED NULL,
    puissance_moyenne_w SMALLINT UNSIGNED NULL,
    type_sortie VARCHAR(50) NULL,
    meteo VARCHAR(50) NULL,
    id_activite INT NOT NULL,
    CONSTRAINT uq_sortie_activite UNIQUE (id_activite),
    CONSTRAINT fk_sortie_activite FOREIGN KEY (id_activite)
        REFERENCES ACTIVITE (id_activite) ON DELETE CASCADE,
    CONSTRAINT ck_sortie_distance CHECK (distance_km >= 0),
    CONSTRAINT ck_sortie_vitesse CHECK (vitesse_moyenne_kmh >= 0)
) ENGINE=InnoDB;

CREATE TABLE SEANCE_MUSCULATION (
    id_seance_musculation INT AUTO_INCREMENT PRIMARY KEY,
    id_activite INT NOT NULL,
    CONSTRAINT uq_seance_activite UNIQUE (id_activite),
    CONSTRAINT fk_seance_activite FOREIGN KEY (id_activite)
        REFERENCES ACTIVITE (id_activite) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE GROUPE_MUSCULAIRE (
    id_groupe_musculaire INT AUTO_INCREMENT PRIMARY KEY,
    nom_groupe_musculaire VARCHAR(50) NOT NULL,
    CONSTRAINT uq_groupe_nom UNIQUE (nom_groupe_musculaire)
) ENGINE=InnoDB;

CREATE TABLE TRAVAILLER (
    id_seance_musculation INT NOT NULL,
    id_groupe_musculaire INT NOT NULL,
    PRIMARY KEY (id_seance_musculation, id_groupe_musculaire),
    CONSTRAINT fk_travailler_seance FOREIGN KEY (id_seance_musculation)
        REFERENCES SEANCE_MUSCULATION (id_seance_musculation) ON DELETE CASCADE,
    CONSTRAINT fk_travailler_groupe FOREIGN KEY (id_groupe_musculaire)
        REFERENCES GROUPE_MUSCULAIRE (id_groupe_musculaire) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE EXERCICE (
    id_exercice INT AUTO_INCREMENT PRIMARY KEY,
    nom_exercice VARCHAR(100) NOT NULL,
    CONSTRAINT uq_exercice_nom UNIQUE (nom_exercice)
) ENGINE=InnoDB;

CREATE TABLE EXERCICE_SEANCE (
    id_exercice_seance INT AUTO_INCREMENT PRIMARY KEY,
    ordre TINYINT UNSIGNED NOT NULL,
    id_seance_musculation INT NOT NULL,
    id_exercice INT NOT NULL,
    CONSTRAINT uq_exercice_seance_ordre UNIQUE (id_seance_musculation, ordre),
    CONSTRAINT fk_exercice_seance_seance FOREIGN KEY (id_seance_musculation)
        REFERENCES SEANCE_MUSCULATION (id_seance_musculation) ON DELETE CASCADE,
    CONSTRAINT fk_exercice_seance_exercice FOREIGN KEY (id_exercice)
        REFERENCES EXERCICE (id_exercice) ON DELETE RESTRICT,
    CONSTRAINT ck_exercice_seance_ordre CHECK (ordre > 0)
) ENGINE=InnoDB;

CREATE TABLE SERIE (
    id_serie INT AUTO_INCREMENT PRIMARY KEY,
    numero_serie TINYINT UNSIGNED NOT NULL,
    repetitions SMALLINT UNSIGNED NOT NULL,
    charge_kg DECIMAL(6,2) NOT NULL,
    temps_repos_s SMALLINT UNSIGNED NULL,
    est_echauffement BOOLEAN NOT NULL DEFAULT FALSE,
    rpe TINYINT UNSIGNED NULL,
    id_exercice_seance INT NOT NULL,
    CONSTRAINT uq_serie_numero UNIQUE (id_exercice_seance, numero_serie),
    CONSTRAINT fk_serie_exercice_seance FOREIGN KEY (id_exercice_seance)
        REFERENCES EXERCICE_SEANCE (id_exercice_seance) ON DELETE CASCADE,
    CONSTRAINT ck_serie_numero CHECK (numero_serie > 0),
    CONSTRAINT ck_serie_repetitions CHECK (repetitions > 0),
    CONSTRAINT ck_serie_charge CHECK (charge_kg >= 0),
    CONSTRAINT ck_serie_echauffement CHECK (est_echauffement IN (0, 1)),
    CONSTRAINT ck_serie_rpe CHECK (rpe BETWEEN 1 AND 10)
) ENGINE=InnoDB;

-- REGLES A VERIFIER PAR L'APPLICATION, DANS UNE TRANSACTION :
-- 1. Partition XT : chaque ACTIVITE possede exactement un detail correspondant
--    a son SPORT (SORTIE_CYCLISME ou SEANCE_MUSCULATION), jamais les deux.
--    Lors d'un changement de sport, remplacer le detail dans la meme transaction.
-- 2. Une seance valide contient au moins un EXERCICE_SEANCE, chaque exercice
--    realise contient au moins une SERIE et la seance travaille au moins un groupe.
--    Verifier aussi ces minima lors des suppressions d'enfants.
-- 3. UTILISER : proprietaire et sport du MATERIEL identiques a ceux de l'ACTIVITE.
--    Verifier egalement les modifications ulterieures des parents.
-- 4. RAPPEL : le materiel vise appartient a son createur ; si un sport et un
--    materiel sont renseignes, leurs sports doivent correspondre.
-- 5. Chaque INDICATEUR disponible est autorise pour au moins un SPORT.
-- 6. Progression et statut des objectifs sont recalcules apres modification des
--    activites et a l'echeance ; l'abandon reste une action manuelle.
--    Un objectif de nombre de seances doit avoir une valeur cible entiere.
-- 7. La vitesse moyenne est optionnelle dans le MPD. Si elle est calculee depuis
--    distance_km et duree_min, la recalculer ensemble apres modification.
-- Ces regles inter-tables ne sont pas garanties par de simples CHECK ou FK.
-- Les statistiques, le calendrier et les totaux du materiel sont des requetes
-- calculees, pas des tables supplementaires.
