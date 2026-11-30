<?php
    /*
     * Accès aux activités : pas de HTML ni de redirection dans le modèle.
     * $userId provient de la session, jamais d'un champ du formulaire.
     * Les unités reçues ici sont celles de MySQL : mètres, secondes et date UTC.
     */

    /** Vérifie qu'un ancien compte en session existe toujours et reste actif. */
    function isActivityUserActive(PDO $pdo, int $userId): bool
    {
        $query = $pdo->prepare('SELECT id FROM users WHERE id = :user_id AND status = :status');
        $query->execute(['user_id' => $userId, 'status' => 'active']);
        return $query->fetchColumn() !== false;
    }

    /** Compte uniquement les activités du propriétaire pour calculer la pagination. */
    function countUserActivities(PDO $pdo, int $userId): int
    {
        $query = $pdo->prepare('SELECT COUNT(*) FROM activities WHERE user_id = :user_id');
        $query->execute(['user_id' => $userId]);
        return (int) $query->fetchColumn();
    }

    /** Retourne une page d'activités, de la plus récente à la plus ancienne. */
    function selectUserActivities(PDO $pdo, int $userId, int $limit, int $offset): array
    {
        $query = $pdo->prepare('SELECT id, title, sport, activity_type, started_at, timezone,
            duration_s, distance_m, elevation_gain_m, perceived_exertion, feeling, notes
            FROM activities WHERE user_id = :user_id
            ORDER BY started_at DESC, id DESC LIMIT :limit OFFSET :offset');
        // LIMIT et OFFSET sont des entiers ; MySQL ne doit pas les recevoir comme des chaînes.
        $query->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    /** Crée une sortie manuelle privée : le navigateur ne choisit ni son propriétaire ni sa visibilité. */
    function insertCyclingActivity(PDO $pdo, int $userId, array $activity): void
    {
        // INSERT ... SELECT vérifie aussi que le compte est actif au moment de l'écriture.
        $query = $pdo->prepare('INSERT INTO activities
            (user_id, title, sport, activity_type, source, started_at, timezone, duration_s,
             distance_m, elevation_gain_m, perceived_exertion, feeling, notes, visibility)
            SELECT id, :title, :sport, :activity_type, :source, :started_at, :timezone, :duration_s,
                :distance_m, :elevation_gain_m, :perceived_exertion, :feeling, :notes, :visibility
            FROM users WHERE id = :user_id AND status = :status');
        $query->execute([
            'user_id' => $userId, 'status' => 'active', 'title' => $activity['title'],
            'sport' => 'cycling', 'activity_type' => $activity['activity_type'], 'source' => 'manual',
            'started_at' => $activity['started_at'], 'timezone' => $activity['timezone'],
            'duration_s' => $activity['duration_s'], 'distance_m' => $activity['distance_m'],
            'elevation_gain_m' => $activity['elevation_gain_m'],
            'perceived_exertion' => $activity['perceived_exertion'], 'feeling' => $activity['feeling'],
            'notes' => $activity['notes'], 'visibility' => 'private'
        ]);
        if ($query->rowCount() !== 1) {
            throw new RuntimeException('Le compte ne permet plus de créer une activité.');
        }
    }
