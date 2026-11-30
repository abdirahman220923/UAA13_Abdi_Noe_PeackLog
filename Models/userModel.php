<?php
    /*
     * Accès aux données du compte et du profil sportif.
     * Les contrôleurs valident les saisies, puis appellent ces fonctions avec $pdo.
     * prepare() définit la requête ; execute() lui transmet les valeurs séparément.
     * Ce fichier ne génère ni page HTML, ni session, ni redirection.
     */

    /** Retourne le compte trouvé (objet), ou false si l'adresse n'existe pas. */
    function selectUserByEmail(PDO $pdo, string $email): object|false
    {
        $query = $pdo->prepare('SELECT id, email, password_hash, first_name, last_name, status FROM users WHERE email = :email LIMIT 1');
        $query->execute(['email' => $email]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    /** Crée ensemble le compte et son profil sportif vide. Le contrôleur gère les doublons. */
    function insertUser(PDO $pdo, string $firstName, string $lastName, string $email, string $password): void
    {
        // Le mot de passe brut n'est jamais enregistré ; password_verify() vérifiera ce hash.
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        // Une transaction enregistre les deux lignes ensemble, ou n'en enregistre aucune.
        $pdo->beginTransaction();
        try {
            $query = $pdo->prepare('INSERT INTO users (first_name, last_name, email, password_hash) VALUES (:first_name, :last_name, :email, :password_hash)');
            $query->execute([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password_hash' => $passwordHash
            ]);
            // Récupère la clé du compte qui vient d'être créé pour lui associer son profil.
            $userId = (int) $pdo->lastInsertId();
            $query = $pdo->prepare('INSERT INTO athlete_profiles (user_id) VALUES (:user_id)');
            $query->execute(['user_id' => $userId]);
            // Valide toutes les requêtes de la transaction une fois qu'elles ont réussi.
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            // Transmet l'erreur au contrôleur après avoir annulé les écritures partielles.
            throw $e;
        }
    }

    /** Met à jour la date de dernière connexion réussie, en UTC. */
    function updateUserLastLogin(PDO $pdo, int $userId): void
    {
        $query = $pdo->prepare('UPDATE users SET last_login_at = UTC_TIMESTAMP() WHERE id = :id');
        $query->execute(['id' => $userId]);
    }

    /** Réunit identité, profil et dernières mesures ; false si le compte n'est plus actif. */
    function selectAthleteProfile(PDO $pdo, int $userId): object|false
    {
        // Les LEFT JOIN acceptent un profil encore vide. La sous-requête choisit sa dernière mesure.
        $query = $pdo->prepare('SELECT u.first_name, u.last_name, u.email, p.birth_date, p.height_cm, p.experience_level,
            m.weight_kg, m.ftp_w, m.max_heart_rate_bpm, m.resting_heart_rate_bpm
            FROM users u LEFT JOIN athlete_profiles p ON p.user_id = u.id
            LEFT JOIN athlete_measurements m ON m.id = (
                SELECT id FROM athlete_measurements WHERE user_id = u.id ORDER BY measured_on DESC, id DESC LIMIT 1
            ) WHERE u.id = :user_id AND u.status = :status');
        $query->execute(['user_id' => $userId, 'status' => 'active']);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    /** Retourne les sports indexés par leur code : $sports['cycling']['weekly_sessions']. */
    function selectAthleteSports(PDO $pdo, int $userId): array
    {
        $query = $pdo->prepare('SELECT sport_code, weekly_sessions, practice_type FROM athlete_sports WHERE user_id = :user_id ORDER BY sport_code');
        $query->execute(['user_id' => $userId]);
        // FETCH_UNIQUE utilise la première colonne (sport_code) comme clé du tableau.
        return $query->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
    }

    /** Retourne une liste simple de codes, par exemple ['back', 'legs']. */
    function selectAthleteMuscleGroups(PDO $pdo, int $userId): array
    {
        $query = $pdo->prepare('SELECT muscle_group FROM athlete_muscle_groups WHERE user_id = :user_id ORDER BY muscle_group');
        $query->execute(['user_id' => $userId]);
        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Sert à choisir la destination après connexion : profil à compléter ou accueil. */
    function hasCompletedAthleteProfile(PDO $pdo, int $userId): bool
    {
        $profile = selectAthleteProfile($pdo, $userId);
        return $profile && $profile->birth_date !== null && $profile->height_cm !== null
            && $profile->weight_kg !== null && count(selectAthleteSports($pdo, $userId)) > 0;
    }

    /**
     * Enregistre le profil, les mesures, les sports et les groupes musculaires ensemble.
     * $userId vient de la session. $account reste vide lors de la première saisie sportive.
     * En modification, $account contient aussi l'identité et un éventuel nouveau mot de passe.
     * Les données sont déjà validées par userController.php avant l'appel.
     */
    function saveAthleteProfile(PDO $pdo, int $userId, array $profile, array $sports, array $muscleGroups, array $account = []): void
    {
        $pdo->beginTransaction();
        try {
            // Verrouiller le proprietaire evite deux modifications simultanees du profil.
            $query = $pdo->prepare('SELECT id FROM users WHERE id = :user_id AND status = :status FOR UPDATE');
            $query->execute(['user_id' => $userId, 'status' => 'active']);
            if (!$query->fetchColumn()) {
                throw new RuntimeException('Compte indisponible.');
            }
            if ($account !== []) {
                // COALESCE conserve le hash actuel si aucun nouveau mot de passe n'est demandé.
                $query = $pdo->prepare('UPDATE users SET first_name = :first_name, last_name = :last_name,
                    email = :email, password_hash = COALESCE(:password_hash, password_hash) WHERE id = :user_id');
                $query->execute([
                    'first_name' => $account['first_name'], 'last_name' => $account['last_name'],
                    'email' => $account['email'], 'user_id' => $userId,
                    'password_hash' => $account['new_password'] === '' ? null : password_hash($account['new_password'], PASSWORD_DEFAULT)
                ]);
            }
            // Crée la ligne de profil si elle manque ; une ligne existante est conservée.
            $query = $pdo->prepare('INSERT INTO athlete_profiles (user_id) VALUES (:user_id) ON DUPLICATE KEY UPDATE user_id = athlete_profiles.user_id');
            $query->execute(['user_id' => $userId]);
            $query = $pdo->prepare('UPDATE athlete_profiles SET birth_date = :birth_date, height_cm = :height_cm, experience_level = :experience_level WHERE user_id = :user_id');
            $query->execute([
                'birth_date' => $profile['birth_date'], 'height_cm' => $profile['height_cm'],
                'experience_level' => $profile['experience_level'], 'user_id' => $userId
            ]);
            // Historique par jour : une correction le meme jour actualise sa mesure.
            // La contrainte UNIQUE(user_id, measured_on) déclenche ON DUPLICATE KEY UPDATE.
            // Une autre date crée une nouvelle ligne ; les mesures des jours précédents restent.
            $query = $pdo->prepare('INSERT INTO athlete_measurements
                (user_id, measured_on, weight_kg, ftp_w, max_heart_rate_bpm, resting_heart_rate_bpm)
                VALUES (:user_id, :measured_on, :weight_kg, :ftp_w, :max_hr, :rest_hr) AS new
                ON DUPLICATE KEY UPDATE weight_kg = new.weight_kg, ftp_w = new.ftp_w,
                max_heart_rate_bpm = new.max_heart_rate_bpm, resting_heart_rate_bpm = new.resting_heart_rate_bpm');
            $query->execute([
                'user_id' => $userId, 'measured_on' => (new DateTimeImmutable('now', new DateTimeZone('Europe/Brussels')))->format('Y-m-d'),
                'weight_kg' => $profile['weight_kg'], 'ftp_w' => $profile['ftp_w'] === '' ? null : $profile['ftp_w'],
                'max_hr' => $profile['max_heart_rate_bpm'] === '' ? null : $profile['max_heart_rate_bpm'],
                'rest_hr' => $profile['resting_heart_rate_bpm'] === '' ? null : $profile['resting_heart_rate_bpm']
            ]);
            // Remplace uniquement les choix de CE compte par la sélection actuelle du formulaire.
            // Une case décochée disparaît ainsi sans laisser d'ancien choix dans la table.
            $query = $pdo->prepare('DELETE FROM athlete_sports WHERE user_id = :user_id');
            $query->execute(['user_id' => $userId]);
            $query = $pdo->prepare('INSERT INTO athlete_sports (user_id, sport_code, weekly_sessions, practice_type) VALUES (:user_id, :sport_code, :weekly_sessions, :practice_type)');
            foreach ($sports as $sportCode => $sport) {
                $query->execute([
                    'user_id' => $userId, 'sport_code' => $sportCode, 'weekly_sessions' => $sport['weekly_sessions'],
                    'practice_type' => $sport['practice_type'] ?: null
                ]);
            }
            // Même principe pour les groupes musculaires ; une liste vide retire les anciens choix.
            $query = $pdo->prepare('DELETE FROM athlete_muscle_groups WHERE user_id = :user_id');
            $query->execute(['user_id' => $userId]);
            $query = $pdo->prepare('INSERT INTO athlete_muscle_groups (user_id, muscle_group) VALUES (:user_id, :muscle_group)');
            foreach ($muscleGroups as $muscleGroup) {
                $query->execute(['user_id' => $userId, 'muscle_group' => $muscleGroup]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            // Toute erreur annule aussi les changements précédents de cette transaction.
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
