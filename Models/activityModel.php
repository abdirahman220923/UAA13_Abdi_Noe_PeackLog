<?php
    /* ACTIVITE contient le tronc commun ; SORTIE_CYCLISME contient le détail vélo.
     * Toutes les lectures personnelles filtrent id_utilisateur depuis la session. */
    function selectSportCyclisme(PDO $pdo)
    {
        $query = $pdo->prepare('SELECT id_sport FROM SPORT WHERE nom_sport = :nom');
        $query->execute(['nom' => 'Cyclisme']);
        $idSport = $query->fetchColumn();
        if ($idSport === false) {
            return false;
        }

        return (int) $idSport;
    }

    function countActivites(PDO $pdo, int $idUtilisateur): int
    {
        $query = $pdo->prepare('SELECT COUNT(*) FROM ACTIVITE WHERE id_utilisateur = :id');
        $query->execute(['id' => $idUtilisateur]);
        return (int) $query->fetchColumn();
    }

    function selectActivites(PDO $pdo, int $idUtilisateur, int $limit, int $offset): array
    {
        $query = $pdo->prepare('SELECT a.*, s.nom_sport, c.distance_km, c.denivele_m, c.type_sortie,
            c.fc_moyenne_bpm, c.cadence_moyenne_rpm, c.puissance_moyenne_w, c.meteo
            FROM ACTIVITE a JOIN SPORT s ON s.id_sport = a.id_sport
            LEFT JOIN SORTIE_CYCLISME c ON c.id_activite = a.id_activite
            WHERE a.id_utilisateur = :id ORDER BY a.date_activite DESC, a.id_activite DESC LIMIT :limite OFFSET :debut');
        $query->bindValue(':id', $idUtilisateur, PDO::PARAM_INT);
        $query->bindValue(':limite', $limit, PDO::PARAM_INT);
        $query->bindValue(':debut', $offset, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    function insertSortieCyclisme(PDO $pdo, int $idUtilisateur, array $activite, array $sortie): void
    {
        $pdo->beginTransaction();
        try {
            // Retrouver le sport côté serveur : un champ POST ne peut pas créer un détail incohérent.
            $sport = selectSportCyclisme($pdo);
            if ($sport === false) {
                throw new RuntimeException('Le catalogue Cyclisme manque.');
            }
            $query = $pdo->prepare('INSERT INTO ACTIVITE
                (titre_activite, date_activite, duree_min, lieu_activite, notes_activite, ressenti, rpe, id_utilisateur, id_sport)
                VALUES (:titre, :date, :duree, :lieu, :notes, :ressenti, :rpe, :utilisateur, :sport)');
            // Les champs facultatifs vides deviennent NULL. La valeur "0" reste conservée.
            foreach (['lieu_activite', 'notes_activite', 'ressenti', 'rpe'] as $champ) {
                if ($activite[$champ] === '') {
                    $activite[$champ] = null;
                }
            }
            $query->execute([
                'titre' => $activite['titre_activite'],
                'date' => $activite['date_activite'],
                'duree' => $activite['duree_min'],
                'lieu' => $activite['lieu_activite'],
                'notes' => $activite['notes_activite'],
                'ressenti' => $activite['ressenti'],
                'rpe' => $activite['rpe'],
                'utilisateur' => $idUtilisateur,
                'sport' => $sport
            ]);
            $idActivite = (int) $pdo->lastInsertId();
            // Le MPD prévoit une vitesse stockée : calculée ici, jamais acceptée depuis le formulaire.
            $vitesse = round((float) $sortie['distance_km'] * 60 / (int) $activite['duree_min'], 2);
            $query = $pdo->prepare('INSERT INTO SORTIE_CYCLISME
                (id_activite, distance_km, denivele_m, vitesse_moyenne_kmh, fc_moyenne_bpm,
                 cadence_moyenne_rpm, puissance_moyenne_w, type_sortie, meteo)
                VALUES (:activite, :distance, :denivele, :vitesse, :fc, :cadence, :puissance, :type, :meteo)');
            foreach (['denivele_m', 'fc_moyenne_bpm', 'cadence_moyenne_rpm', 'puissance_moyenne_w', 'type_sortie', 'meteo'] as $champ) {
                if ($sortie[$champ] === '') {
                    $sortie[$champ] = null;
                }
            }
            $query->execute([
                'activite' => $idActivite,
                'distance' => $sortie['distance_km'],
                'vitesse' => $vitesse,
                'denivele' => $sortie['denivele_m'],
                'fc' => $sortie['fc_moyenne_bpm'],
                'cadence' => $sortie['cadence_moyenne_rpm'],
                'puissance' => $sortie['puissance_moyenne_w'],
                'type' => $sortie['type_sortie'],
                'meteo' => $sortie['meteo']
            ]);
            // La transaction garantit une activité ET son détail vélo, sans demi-enregistrement.
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
