<?php
    // Pages du compte : GET affiche le formulaire, POST traite la saisie.
    // Les requêtes sont dans userModel.php. $template choisit la vue affichée par base.php.
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (!in_array($uri, ['/inscription', '/connexion', '/connection', '/deconnexion', '/profil', '/profil/modifier'], true)) {
        return;
    }
    require_once('Models/userModel.php');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $errors = [];
    $compte = [
        'nom_utilisateur' => '',
        'prenom_utilisateur' => '',
        'email' => '',
        'password' => ''
    ];
    if (!in_array($method, ['GET', 'HEAD', 'POST'], true) || ($uri === '/deconnexion' && $method !== 'POST')) {
        http_response_code(405);
        if ($uri === '/deconnexion') {
            header('Allow: POST');
        } else {
            header('Allow: GET, HEAD, POST');
        }
        $title = 'Méthode non autorisée';
        $template = 'Views/Errors/http.php';
        require_once('Views/base.php');
        return;
    }
    if ($method === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            $errors[] = 'Le formulaire a expiré. Réessaie depuis cette page.';
        }
    }
    if ($uri === '/deconnexion' && $errors === []) {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: /connexion', true, 303);
        exit;
    }

    try {
        if ($uri === '/profil' || $uri === '/profil/modifier') {
            // Le profil appartient au compte connecté, pas à un identifiant reçu du formulaire.
            $idUtilisateur = (int) ($_SESSION['user']['id_utilisateur'] ?? 0);
            if ($idUtilisateur > 0) {
                $utilisateur = selectUtilisateurParId($pdo, $idUtilisateur);
            } else {
                $utilisateur = false;
            }
            if (!$utilisateur) {
                unset($_SESSION['user']);
                header('Location: /connexion', true, 303);
                exit;
            }
            $catalogueSports = selectSports($pdo);
            $pratiques = selectPratiques($pdo, $idUtilisateur);
            $niveaux = [
                'debutant' => 'Débutant',
                'intermediaire' => 'Intermédiaire',
                'avance' => 'Avancé'
            ];
            $profilComplet = profilEstComplet($utilisateur, $pratiques);
            $modifierCompte = $profilComplet || $uri === '/profil/modifier';
            foreach (['nom_utilisateur', 'prenom_utilisateur', 'email'] as $champ) {
                $compte[$champ] = $utilisateur->$champ;
            }
            $profil = [];
            foreach (['date_naissance', 'poids_kg', 'taille_cm'] as $champ) {
                $profil[$champ] = (string) ($utilisateur->$champ ?? '');
            }
            $today = (new DateTimeImmutable('now', new DateTimeZone('Europe/Brussels')))->format('Y-m-d');

            if ($method === 'POST') {
                // Les valeurs saisies restent visibles après erreur, sauf les mots de passe.
                if ($modifierCompte) {
                    foreach (['nom_utilisateur', 'prenom_utilisateur', 'email'] as $champ) {
                        if (is_string($_POST[$champ] ?? null)) {
                            $compte[$champ] = trim($_POST[$champ]);
                        } else {
                            $compte[$champ] = '';
                        }
                    }
                    $compte['email'] = strtolower($compte['email']);
                    if (!preg_match('/^.{1,50}$/us', $compte['nom_utilisateur']) || !preg_match('/^.{1,50}$/us', $compte['prenom_utilisateur'])) {
                        $errors[] = 'Nom et prénom : 1 à 50 caractères.';
                    }
                    if (strlen($compte['email']) > 255 || !filter_var($compte['email'], FILTER_VALIDATE_EMAIL)) {
                        $errors[] = 'Adresse e-mail invalide.';
                    }
                    if (is_string($_POST['new_password'] ?? null)) {
                        $compte['password'] = $_POST['new_password'];
                    } else {
                        $compte['password'] = '';
                    }
                    if (is_string($_POST['confirmation'] ?? null)) {
                        $confirmation = $_POST['confirmation'];
                    } else {
                        $confirmation = '';
                    }
                    if ($compte['password'] !== '' || $confirmation !== '') {
                        if (is_string($_POST['current_password'] ?? null)) {
                            $actuel = $_POST['current_password'];
                        } else {
                            $actuel = '';
                        }
                        if (!password_verify($actuel, $utilisateur->mot_de_passe_hache)) {
                            $errors[] = 'Le mot de passe actuel est incorrect.';
                        }
                        if (!preg_match('/^.{4,}$/us', $compte['password']) || strlen($compte['password']) > 72 || str_contains($compte['password'], "\0")) {
                            $errors[] = 'Nouveau mot de passe : 4 caractères minimum et 72 octets maximum.';
                        }
                        if ($compte['password'] !== $confirmation) {
                            $errors[] = 'Les nouveaux mots de passe doivent être identiques.';
                        }
                    }
                }
                foreach (array_keys($profil) as $champ) {
                    if (is_string($_POST[$champ] ?? null)) {
                        $profil[$champ] = trim($_POST[$champ]);
                    } else {
                        $profil[$champ] = '';
                    }
                }
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $profil['date_naissance'])) {
                    $naissance = DateTimeImmutable::createFromFormat('!Y-m-d', $profil['date_naissance']);
                } else {
                    $naissance = false;
                }
                if (!$naissance || $naissance->format('Y-m-d') !== $profil['date_naissance'] || $profil['date_naissance'] >= $today || $profil['date_naissance'] < '1900-01-01') {
                    $errors[] = 'Date de naissance invalide.';
                }
                $profil['poids_kg'] = str_replace(',', '.', $profil['poids_kg']);
                if (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $profil['poids_kg']) || (float) $profil['poids_kg'] <= 0 || (float) $profil['poids_kg'] > 999.99) {
                    $errors[] = 'Poids positif, avec deux décimales maximum.';
                }
                if (!ctype_digit($profil['taille_cm']) || (int) $profil['taille_cm'] < 50 || (int) $profil['taille_cm'] > 300) {
                    $errors[] = 'Taille attendue entre 50 et 300 cm.';
                }

                // Le MPD définit un niveau PAR sport ; la fréquence peut rester vide (NULL).
                $pratiques = [];
                $selection = $_POST['sports'] ?? [];
                if (is_array($_POST['niveaux'] ?? null)) {
                    $niveauxRecus = $_POST['niveaux'];
                } else {
                    $niveauxRecus = [];
                }
                if (is_array($_POST['frequences'] ?? null)) {
                    $frequences = $_POST['frequences'];
                } else {
                    $frequences = [];
                }
                if (!is_array($selection) || $selection === [] || count($selection) > count($catalogueSports)) {
                    $errors[] = 'Sélectionne au moins un sport du catalogue.';
                    $selection = [];
                }
                foreach ($selection as $sport) {
                    if (!is_string($sport) || !ctype_digit($sport) || !isset($catalogueSports[(int) $sport])) {
                        $errors[] = 'Sport invalide.';
                        continue;
                    }
                    if (is_string($niveauxRecus[$sport] ?? null)) {
                        $niveau = $niveauxRecus[$sport];
                    } else {
                        $niveau = '';
                    }
                    if (is_string($frequences[$sport] ?? null)) {
                        $frequence = trim($frequences[$sport]);
                    } else {
                        $frequence = '';
                    }
                    $pratiques[(int) $sport] = ['niveau' => $niveau, 'frequence_hebdomadaire' => $frequence];
                    if (!isset($niveaux[$niveau])) {
                        $errors[] = 'Choisis un niveau valide pour chaque sport.';
                    }
                    if ($frequence !== '' && (!ctype_digit($frequence) || (int) $frequence > 21)) {
                        $errors[] = 'Fréquence : 0 à 21 séances par semaine, ou champ vide.';
                    }
                }
                if ($errors === []) {
                    try {
                        enregistrerProfil($pdo, $idUtilisateur, $compte, $profil, $pratiques);
                        $_SESSION['user']['prenom_utilisateur'] = $compte['prenom_utilisateur'];
                        $_SESSION['profile_saved'] = true;
                        header('Location: /profil', true, 303);
                        exit;
                    } catch (PDOException $e) {
                        if ($e->getCode() !== '23000') {
                            throw $e;
                        }
                        $errors[] = 'Adresse e-mail déjà utilisée ou sport indisponible. Aucune modification enregistrée.';
                    }
                }
            }
            $afficherResume = $profilComplet && $uri === '/profil' && $method !== 'POST';
            if ($afficherResume) {
                $title = 'Mon profil';
            } elseif ($modifierCompte) {
                $title = 'Modifier mon profil';
            } else {
                $title = 'Compléter mon profil sportif';
            }
            $actionProfil = '/profil';
            if ($modifierCompte) {
                $actionProfil = '/profil/modifier';
            }
            $retourProfil = '/home';
            if ($profilComplet) {
                $retourProfil = '/profil';
            }
            $dateNaissanceMax = new DateTimeImmutable($today);
            $dateNaissanceMax = $dateNaissanceMax->modify('-1 day')->format('Y-m-d');
            if ($afficherResume) {
                $template = 'Views/User/userProfil.php';
            } else {
                $template = 'Views/User/userModifierProfil.php';
            }
        } else {
            if (isset($_SESSION['user']['id_utilisateur']) && $uri !== '/deconnexion') {
                header('Location: /home', true, 303);
                exit;
            }
            if ($method === 'POST' && $uri !== '/deconnexion') {
                foreach (array_keys($compte) as $champ) {
                    if (is_string($_POST[$champ] ?? null)) {
                        $compte[$champ] = $_POST[$champ];
                    } else {
                        $compte[$champ] = '';
                    }
                    if ($champ !== 'password') {
                        $compte[$champ] = trim($compte[$champ]);
                    }
                }
                $compte['email'] = strtolower($compte['email']);
                if (strlen($compte['email']) > 255 || !filter_var($compte['email'], FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Adresse e-mail invalide.';
                }
                if ($uri === '/inscription') {
                    if (!preg_match('/^.{1,50}$/us', $compte['nom_utilisateur']) || !preg_match('/^.{1,50}$/us', $compte['prenom_utilisateur'])) {
                        $errors[] = 'Nom et prénom : 1 à 50 caractères.';
                    }
                    if (!preg_match('/^.{4,}$/us', $compte['password']) || strlen($compte['password']) > 72 || str_contains($compte['password'], "\0")) {
                        $errors[] = 'Mot de passe : 4 caractères minimum et 72 octets maximum pour la bêta.';
                    }
                    if ($compte['password'] !== ($_POST['confirmation'] ?? null)) {
                        $errors[] = 'Les mots de passe doivent être identiques.';
                    }
                } elseif ($compte['password'] === '' || strlen($compte['password']) > 72 || str_contains($compte['password'], "\0")) {
                    $errors[] = 'Mot de passe invalide.';
                }
                if ($errors === []) {
                    $utilisateur = selectUtilisateurParEmail($pdo, $compte['email']);
                    if ($uri === '/inscription') {
                        if ($utilisateur) {
                            $errors[] = 'Cette adresse e-mail est déjà utilisée.';
                        } else {
                            try {
                                insertUtilisateur($pdo, $compte);
                                $_SESSION['registration_success'] = true;
                                header('Location: /connexion', true, 303);
                                exit;
                            } catch (PDOException $e) {
                                if ($e->getCode() !== '23000') {
                                    throw $e;
                                }
                                $errors[] = 'Cette adresse e-mail est déjà utilisée.';
                            }
                        }
                    } elseif (!$utilisateur || !password_verify($compte['password'], $utilisateur->mot_de_passe_hache)) {
                        $errors[] = 'Adresse e-mail ou mot de passe incorrect.';
                    } else {
                        $pratiques = selectPratiques($pdo, (int) $utilisateur->id_utilisateur);
                        $complet = profilEstComplet($utilisateur, $pratiques);
                        session_regenerate_id(true);
                        // La session garde seulement l'identifiant et le prénom du compte.
                        $_SESSION['user'] = [
                            'id_utilisateur' => (int) $utilisateur->id_utilisateur,
                            'prenom_utilisateur' => $utilisateur->prenom_utilisateur
                        ];
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                        if ($complet) {
                            header('Location: /home', true, 303);
                        } else {
                            header('Location: /profil', true, 303);
                        }
                        exit;
                    }
                }
            }
            if ($uri === '/inscription') {
                $title = 'Inscription';
            } else {
                $title = 'Connexion';
            }
            if ($uri === '/inscription') {
                $template = 'Views/User/userInscription.php';
            } else {
                $template = 'Views/User/userConnection.php';
            }
        }
        if ($method === 'POST' && $errors !== [] && http_response_code() !== 403) {
            http_response_code(422);
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(503);
        $title = 'Compte temporairement indisponible';
        $template = 'Views/Errors/http.php';
    }
    require_once('Views/base.php');
