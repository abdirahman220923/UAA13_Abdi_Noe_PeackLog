<?php
    /*
     * Activités : GET /activites affiche la liste ; GET /activites/ajouter affiche le formulaire.
     * POST /activites/ajouter valide puis enregistre une sortie cycliste.
     * Même technique que les autres contrôleurs : modèle -> $template -> Views/base.php.
     */
    if (isset($template)) {
        return;
    }
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (!in_array($uri, ['/activites', '/activites/ajouter'], true)) {
        return;
    }
    require_once('Models/activityModel.php');

    // Toutes ces pages sont personnelles : l'identifiant vient exclusivement de la session.
    if (!isset($_SESSION['user'])) {
        header('Location: /connexion', true, 303);
        exit;
    }
    $userId = (int) $_SESSION['user']['id'];
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $allowedMethods = $uri === '/activites' ? ['GET', 'HEAD'] : ['GET', 'HEAD', 'POST'];
    if (!in_array($method, $allowedMethods, true)) {
        http_response_code(405);
        header('Allow: ' . implode(', ', $allowedMethods));
        $title = 'Méthode non autorisée';
        $template = 'Views/Errors/http.php';
        require_once('Views/base.php');
        return;
    }

    // Les codes correspondent au schéma SQL ; les valeurs françaises servent à l'affichage.
    $activityTypes = [
        'endurance' => 'Endurance', 'intervals' => 'Fractionné', 'race' => 'Course',
        'group' => 'Sortie en groupe', 'recovery' => 'Récupération', 'other' => 'Autre'
    ];
    $activitySportLabels = ['cycling' => 'Cyclisme', 'running' => 'Course à pied', 'swimming' => 'Natation', 'strength' => 'Musculation', 'other' => 'Autre'];
    // Les heures saisies sont locales ; la base stocke started_at en UTC.
    $activityTimezone = new DateTimeZone('Europe/Brussels');
    $now = new DateTimeImmutable('now', $activityTimezone);

    try {
        if (!isActivityUserActive($pdo, $userId)) {
            unset($_SESSION['user']);
            header('Location: /connexion', true, 303);
            exit;
        }

        if ($uri === '/activites') {
            // Dix lignes par page évitent de charger tout l'historique d'un coup.
            $perPage = 10;
            $totalActivities = countUserActivities($pdo, $userId);
            $totalPages = max(1, (int) ceil($totalActivities / $perPage));
            $requestedPage = filter_var($_GET['page'] ?? '1', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $currentPage = min($requestedPage === false ? 1 : $requestedPage, $totalPages);
            $activities = selectUserActivities($pdo, $userId, $perPage, ($currentPage - 1) * $perPage);

            // Préparer les dates d'affichage ici : la vue n'a pas à interpréter les fuseaux horaires.
            foreach ($activities as $activity) {
                // Vitesse moyenne sur la durée totale : (mètres / secondes) x 3,6 = km/h.
                // Valeur calculée, pas dupliquée en base ; elle reste cohérente si la sortie est modifiée.
                $activity->average_speed_kmh = (int) $activity->duration_s > 0
                    ? (float) $activity->distance_m / (int) $activity->duration_s * 3.6 : null;
                try {
                    $displayTimezone = new DateTimeZone($activity->timezone);
                } catch (Exception $e) {
                    $displayTimezone = $activityTimezone;
                }
                $localDate = (new DateTimeImmutable($activity->started_at, new DateTimeZone('UTC')))->setTimezone($displayTimezone);
                $activity->display_date = $localDate->format('d/m/Y à H:i');
            }
            $title = 'Mes activités';
            $template = 'Views/Activities/pageActivities.php';
        } else {
            $errors = [];
            // Valeurs initiales du formulaire ; elles seront remplacées par POST en cas d'envoi.
            $activityForm = [
                'title' => '', 'activity_type' => 'endurance', 'activity_date' => $now->format('Y-m-d'),
                'start_time' => $now->format('H:i'), 'duration_hours' => '0', 'duration_minutes' => '',
                'distance_km' => '', 'elevation_gain_m' => '', 'perceived_exertion' => '', 'feeling' => '', 'notes' => ''
            ];
            if ($method === 'POST') {
                // Garder la saisie pour réafficher le formulaire sur erreur, sans accepter de tableaux inattendus.
                foreach (array_keys($activityForm) as $field) {
                    $activityForm[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
                }
                $token = $_POST['csrf_token'] ?? '';
                if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
                    http_response_code(403);
                    $errors[] = 'Ce formulaire a expiré. Merci de réessayer.';
                }
                if (!preg_match('/^.{1,150}$/us', $activityForm['title'])) {
                    $errors[] = 'Renseigne un titre de 1 à 150 caractères.';
                }
                if (!isset($activityTypes[$activityForm['activity_type']])) {
                    $errors[] = 'Choisis un type de sortie valide.';
                }

                // Comparer la date reconstruite rejette aussi les dates impossibles et les heures
                // inexistantes lors du passage à l'heure d'été (PHP peut les normaliser).
                $dateInput = $activityForm['activity_date'] . ' ' . $activityForm['start_time'];
                $startedAt = preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $dateInput)
                    ? DateTimeImmutable::createFromFormat('!Y-m-d H:i', $dateInput, $activityTimezone) : false;
                if (!$startedAt || $startedAt->format('Y-m-d H:i') !== $dateInput || $activityForm['activity_date'] < '1900-01-01' || $startedAt > $now) {
                    $errors[] = 'Renseigne une date et une heure valides, qui ne soient pas dans le futur.';
                }
                $hours = $activityForm['duration_hours'];
                $minutes = $activityForm['duration_minutes'];
                if (!ctype_digit($hours) || !ctype_digit($minutes) || (int) $hours > 167 || (int) $minutes > 59 || ((int) $hours === 0 && (int) $minutes === 0)) {
                    $errors[] = 'La durée doit être positive : 0 à 167 heures et 0 à 59 minutes.';
                }
                $activityForm['distance_km'] = str_replace(',', '.', $activityForm['distance_km']);
                if (!preg_match('/^\d{1,5}(\.\d{1,2})?$/', $activityForm['distance_km']) || (float) $activityForm['distance_km'] > 10000) {
                    $errors[] = 'La distance doit être comprise entre 0 et 10 000 km, avec deux décimales maximum.';
                }
                if ($activityForm['elevation_gain_m'] !== '' && (!ctype_digit($activityForm['elevation_gain_m']) || (int) $activityForm['elevation_gain_m'] > 100000)) {
                    $errors[] = 'Le dénivelé doit être un entier compris entre 0 et 100 000 mètres.';
                }
                foreach (['perceived_exertion', 'feeling'] as $score) {
                    if ($activityForm[$score] !== '' && (!ctype_digit($activityForm[$score]) || (int) $activityForm[$score] < 1 || (int) $activityForm[$score] > 10)) {
                        $errors[] = 'La difficulté et le ressenti doivent être compris entre 1 et 10.';
                    }
                }
                if (!preg_match('/^.{0,10000}$/us', $activityForm['notes'])) {
                    $errors[] = 'Les notes doivent contenir au maximum 10 000 caractères valides.';
                }

                if (empty($errors)) {
                    // Conversions centralisées : l'interface travaille en km et h/min,
                    // mais toutes les statistiques utiliseront les mètres et secondes de la base.
                    insertCyclingActivity($pdo, $userId, [
                        'title' => $activityForm['title'], 'activity_type' => $activityForm['activity_type'],
                        'started_at' => $startedAt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'),
                        'timezone' => $activityTimezone->getName(), 'duration_s' => (int) $hours * 3600 + (int) $minutes * 60,
                        'distance_m' => (int) round((float) $activityForm['distance_km'] * 1000),
                        'elevation_gain_m' => $activityForm['elevation_gain_m'] === '' ? null : (int) $activityForm['elevation_gain_m'],
                        'perceived_exertion' => $activityForm['perceived_exertion'] === '' ? null : (int) $activityForm['perceived_exertion'],
                        'feeling' => $activityForm['feeling'] === '' ? null : (int) $activityForm['feeling'],
                        'notes' => $activityForm['notes'] === '' ? null : $activityForm['notes']
                    ]);
                    $_SESSION['activity_saved'] = true;
                    // POST -> GET : un rafraîchissement de la liste ne recrée pas la sortie.
                    header('Location: /activites', true, 303);
                    exit;
                }
                if (http_response_code() !== 403) {
                    http_response_code(422);
                }
            }
            $title = 'Ajouter une sortie cycliste';
            $template = 'Views/Activities/pageAddActivity.php';
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(503);
        $title = 'Activités temporairement indisponibles';
        $template = 'Views/Errors/http.php';
    }
    require_once('Views/base.php');
