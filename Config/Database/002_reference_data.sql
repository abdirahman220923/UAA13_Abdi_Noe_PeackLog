-- PeackLog - referentiels de depart du MPD, sans compte ni activite fictive.
-- Executer UNE FOIS apres 001_schema.sql sur la nouvelle base.
-- Les identifiants sont generes ; les relations sont retrouvees par noms uniques.
USE PeackLog;
SET NAMES utf8mb4;
SET time_zone = '+00:00';

START TRANSACTION;

INSERT INTO SPORT (nom_sport) VALUES
    ('Cyclisme'),
    ('Musculation');

-- Les noms sont des libelles metier ; le calcul est defini dans l'application.
-- Distance totale : SUM(distance_km) ; duree totale : SUM(duree_min) ;
-- denivele positif total : SUM(denivele_m) ; nombre de seances : COUNT(*) ;
-- volume de musculation : SUM(charge_kg * repetitions), hors echauffement.
INSERT INTO INDICATEUR (nom_indicateur, unite) VALUES
    ('Distance totale', 'km'),
    ('Duree totale', 'min'),
    ('Denivele positif total', 'm'),
    ('Nombre de seances', 'seance'),
    ('Volume de musculation', 'kg-repetition');

INSERT INTO AUTORISER (id_sport, id_indicateur)
SELECT s.id_sport, i.id_indicateur
FROM SPORT AS s
CROSS JOIN INDICATEUR AS i
WHERE (s.nom_sport = 'Cyclisme'
       AND i.nom_indicateur IN ('Distance totale', 'Duree totale',
                               'Denivele positif total', 'Nombre de seances'))
   OR (s.nom_sport = 'Musculation'
       AND i.nom_indicateur IN ('Duree totale', 'Nombre de seances',
                               'Volume de musculation'));

INSERT INTO GROUPE_MUSCULAIRE (nom_groupe_musculaire) VALUES
    ('Pectoraux'),
    ('Dos'),
    ('Epaules'),
    ('Biceps'),
    ('Triceps'),
    ('Abdominaux'),
    ('Quadriceps'),
    ('Ischio-jambiers'),
    ('Fessiers'),
    ('Mollets');

-- Selon le MPD, les groupes sont choisis pour chaque seance via TRAVAILLER,
-- et ne sont pas relies au catalogue EXERCICE.
INSERT INTO EXERCICE (nom_exercice) VALUES
    ('Developpe couche'),
    ('Pompes'),
    ('Tractions'),
    ('Rowing'),
    ('Developpe militaire'),
    ('Curl biceps'),
    ('Extension triceps'),
    ('Squat'),
    ('Souleve de terre'),
    ('Fentes'),
    ('Elevation des mollets'),
    ('Crunch');

COMMIT;
