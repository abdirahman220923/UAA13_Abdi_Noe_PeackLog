<?php
    // Requêtes du compte et de ses sports. Les formulaires sont traités dans userController.php.
    function selectUtilisateurParEmail(PDO $pdo, string $email)
    {
        $query = $pdo->prepare('SELECT * FROM UTILISATEUR WHERE email = :email');
        $query->execute(['email' => $email]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    function selectUtilisateurParId(PDO $pdo, int $idUtilisateur)
    {
        $query = $pdo->prepare('SELECT * FROM UTILISATEUR WHERE id_utilisateur = :id');
        $query->execute(['id' => $idUtilisateur]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    function insertUtilisateur(PDO $pdo, array $compte): void
    {
        // Le rôle utilise la valeur par défaut du MPD ; aucun rôle reçu du formulaire n'est accepté.
        $query = $pdo->prepare('INSERT INTO UTILISATEUR (nom_utilisateur, prenom_utilisateur, email, mot_de_passe_hache)
            VALUES (:nom, :prenom, :email, :mot_de_passe)');
        $motDePasseHache = password_hash($compte['password'], PASSWORD_DEFAULT);
        $query->execute([
            'nom' => $compte['nom_utilisateur'],
            'prenom' => $compte['prenom_utilisateur'],
            'email' => $compte['email'],
            'mot_de_passe' => $motDePasseHache
        ]);
    }

    // Les identifiants des sports viennent de la base, pas d'un nombre fixé dans le code.
    function selectSports(PDO $pdo): array
    {
        $query = $pdo->query('SELECT id_sport, nom_sport FROM SPORT ORDER BY nom_sport');
        $listeSports = $query->fetchAll(PDO::FETCH_ASSOC);
        $sports = [];

        foreach ($listeSports as $sport) {
            $idSport = $sport['id_sport'];
            unset($sport['id_sport']);
            $sports[$idSport] = $sport;
        }

        return $sports;
    }

    function selectPratiques(PDO $pdo, int $idUtilisateur): array
    {
        $query = $pdo->prepare('SELECT id_sport, niveau, frequence_hebdomadaire FROM PRATIQUER WHERE id_utilisateur = :id');
        $query->execute(['id' => $idUtilisateur]);
        $listePratiques = $query->fetchAll(PDO::FETCH_ASSOC);
        $pratiques = [];

        foreach ($listePratiques as $pratique) {
            $idSport = $pratique['id_sport'];
            unset($pratique['id_sport']);
            $pratiques[$idSport] = $pratique;
        }

        return $pratiques;
    }

    function profilEstComplet(object $utilisateur, array $pratiques): bool
    {
        if ($utilisateur->date_naissance === null) {
            return false;
        }
        if ($utilisateur->poids_kg === null || $utilisateur->taille_cm === null) {
            return false;
        }
        if (count($pratiques) === 0) {
            return false;
        }

        return true;
    }

    // La transaction permet d'annuler l'ensemble si une des requêtes échoue.
    function enregistrerProfil(PDO $pdo, int $idUtilisateur, array $compte, array $profil, array $pratiques): void
    {
        $pdo->beginTransaction();
        try {
            $query = $pdo->prepare('UPDATE UTILISATEUR SET nom_utilisateur = :nom, prenom_utilisateur = :prenom,
                email = :email,
                date_naissance = :naissance, poids_kg = :poids, taille_cm = :taille WHERE id_utilisateur = :id');
            $query->execute([
                'id' => $idUtilisateur,
                'nom' => $compte['nom_utilisateur'],
                'prenom' => $compte['prenom_utilisateur'],
                'email' => $compte['email'],
                'naissance' => $profil['date_naissance'],
                'poids' => $profil['poids_kg'],
                'taille' => $profil['taille_cm']
            ]);
            // Un champ vide signifie que l'utilisateur garde son mot de passe.
            if ($compte['password'] !== '') {
                $motDePasseHache = password_hash($compte['password'], PASSWORD_DEFAULT);
                $query = $pdo->prepare('UPDATE UTILISATEUR SET mot_de_passe_hache = :password WHERE id_utilisateur = :id');
                $query->execute([
                    'password' => $motDePasseHache,
                    'id' => $idUtilisateur
                ]);
            }
            // Remplace uniquement les sports de ce compte ; aucune activité passée n'est supprimée.
            $query = $pdo->prepare('DELETE FROM PRATIQUER WHERE id_utilisateur = :id');
            $query->execute(['id' => $idUtilisateur]);
            $query = $pdo->prepare('INSERT INTO PRATIQUER (id_utilisateur, id_sport, niveau, frequence_hebdomadaire)
                VALUES (:id, :sport, :niveau, :frequence)');
            foreach ($pratiques as $sport => $pratique) {
                $frequence = $pratique['frequence_hebdomadaire'];
                if ($frequence === '') {
                    $frequence = null;
                }
                $query->execute([
                    'id' => $idUtilisateur,
                    'sport' => $sport,
                    'niveau' => $pratique['niveau'],
                    'frequence' => $frequence
                ]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
