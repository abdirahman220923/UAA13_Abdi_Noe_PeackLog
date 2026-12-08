<?php
    /* Modèle du compte : les noms SQL suivent le nouveau MPD français.
     * Pas de table de profil séparée : UTILISATEUR porte les mesures générales,
     * PRATIQUER porte le niveau et la fréquence pour chacun des sports sélectionnés. */
    function selectUtilisateurParEmail(PDO $pdo, string $email): object|false
    {
        $query = $pdo->prepare('SELECT * FROM UTILISATEUR WHERE email = :email');
        $query->execute(['email' => $email]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    function selectUtilisateurParId(PDO $pdo, int $id): object|false
    {
        $query = $pdo->prepare('SELECT * FROM UTILISATEUR WHERE id_utilisateur = :id');
        $query->execute(['id' => $id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    function insertUtilisateur(PDO $pdo, array $compte): void
    {
        // Le rôle utilise la valeur par défaut du MPD ; aucun rôle reçu du formulaire n'est accepté.
        $query = $pdo->prepare('INSERT INTO UTILISATEUR (nom_utilisateur, prenom_utilisateur, email, mot_de_passe_hache)
            VALUES (:nom, :prenom, :email, :mot_de_passe)');
        $query->execute([
            'nom' => $compte['nom_utilisateur'], 'prenom' => $compte['prenom_utilisateur'],
            'email' => $compte['email'], 'mot_de_passe' => password_hash($compte['password'], PASSWORD_DEFAULT)
        ]);
    }

    /** Catalogue réel : ne pas supposer que Cyclisme aura toujours l'identifiant 1. */
    function selectSports(PDO $pdo): array
    {
        return $pdo->query('SELECT id_sport, nom_sport FROM SPORT ORDER BY nom_sport')->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
    }

    function selectPratiques(PDO $pdo, int $id): array
    {
        $query = $pdo->prepare('SELECT id_sport, niveau, frequence_hebdomadaire FROM PRATIQUER WHERE id_utilisateur = :id');
        $query->execute(['id' => $id]);
        return $query->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
    }

    function profilEstComplet(object $utilisateur, array $pratiques): bool
    {
        return $utilisateur->date_naissance !== null && $utilisateur->poids_kg !== null
            && $utilisateur->taille_cm !== null && count($pratiques) > 0;
    }

    /** Sauvegarde indivisible : une erreur (e-mail déjà pris, sport supprimé...) annule tout. */
    function enregistrerProfil(PDO $pdo, int $id, array $compte, array $profil, array $pratiques): void
    {
        $pdo->beginTransaction();
        try {
            $query = $pdo->prepare('UPDATE UTILISATEUR SET nom_utilisateur = :nom, prenom_utilisateur = :prenom,
                email = :email, mot_de_passe_hache = COALESCE(:password, mot_de_passe_hache),
                date_naissance = :naissance, poids_kg = :poids, taille_cm = :taille WHERE id_utilisateur = :id');
            $query->execute([
                'id' => $id, 'nom' => $compte['nom_utilisateur'], 'prenom' => $compte['prenom_utilisateur'],
                'email' => $compte['email'], 'password' => $compte['password'] === '' ? null : password_hash($compte['password'], PASSWORD_DEFAULT),
                'naissance' => $profil['date_naissance'], 'poids' => $profil['poids_kg'], 'taille' => $profil['taille_cm']
            ]);
            // Remplace uniquement les sports de ce compte ; aucune activité passée n'est supprimée.
            $query = $pdo->prepare('DELETE FROM PRATIQUER WHERE id_utilisateur = :id');
            $query->execute(['id' => $id]);
            $query = $pdo->prepare('INSERT INTO PRATIQUER (id_utilisateur, id_sport, niveau, frequence_hebdomadaire)
                VALUES (:id, :sport, :niveau, :frequence)');
            foreach ($pratiques as $sport => $pratique) {
                $query->execute([
                    'id' => $id, 'sport' => $sport, 'niveau' => $pratique['niveau'],
                    'frequence' => $pratique['frequence_hebdomadaire'] === '' ? null : $pratique['frequence_hebdomadaire']
                ]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
