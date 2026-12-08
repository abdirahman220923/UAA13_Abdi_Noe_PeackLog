<?php
    /* Contrôleur vélo adapté au MPD : durée en minutes, distance en km, ressenti sur 5.
     * Le modèle crée ACTIVITE et SORTIE_CYCLISME dans une seule transaction. */
    if (isset($template)) return;
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (!in_array($uri, ['/activites', '/activites/ajouter'], true)) return;
    require_once('Models/userModel.php');
    require_once('Models/activityModel.php');
    $id = (int) ($_SESSION['user']['id_utilisateur'] ?? 0);
    if (!$id || !selectUtilisateurParId($pdo, $id)) { unset($_SESSION['user']); header('Location: /connexion', true, 303); exit; }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $methodes = $uri === '/activites' ? ['GET', 'HEAD'] : ['GET', 'HEAD', 'POST'];
    if (!in_array($method, $methodes, true)) {
        http_response_code(405); header('Allow: ' . implode(', ', $methodes));
        $title = 'Méthode non autorisée'; $template = 'Views/Errors/http.php'; require_once('Views/base.php'); return;
    }
    $typesSortie = ['endurance' => 'Endurance', 'fractionne' => 'Fractionné', 'course' => 'Course', 'groupe' => 'Groupe', 'recuperation' => 'Récupération', 'autre' => 'Autre'];
    // Le nouveau MPD conserve l'UTC mais aucun fuseau par ligne : convention de l'interface = Bruxelles.
    $fuseau = new DateTimeZone('Europe/Brussels');
    $now = new DateTimeImmutable('now', $fuseau);
    try {
        if ($uri === '/activites') {
            $total = countActivites($pdo, $id);
            $pages = max(1, (int) ceil($total / 10));
            $demandee = filter_var($_GET['page'] ?? '1', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $page = min($demandee === false ? 1 : $demandee, $pages);
            $activites = selectActivites($pdo, $id, 10, ($page - 1) * 10);
            foreach ($activites as $activite) {
                $activite->date_affichee = (new DateTimeImmutable($activite->date_activite, new DateTimeZone('UTC')))->setTimezone($fuseau)->format('d/m/Y à H:i');
                $activite->vitesse = $activite->distance_km === null ? null : round((float) $activite->distance_km * 60 / (int) $activite->duree_min, 2);
            }
            $title = 'Mes activités'; $template = 'Views/Activities/pageActivities.php';
        } else {
            if (selectSportCyclisme($pdo) === false) throw new RuntimeException('Importer le catalogue 002_reference_data.sql.');
            $errors = [];
            $form = [
                'titre_activite' => '', 'date' => $now->format('Y-m-d'), 'heure' => $now->format('H:i'),
                'duration_hours' => '0', 'duration_minutes' => '', 'distance_km' => '', 'denivele_m' => '',
                'rpe' => '', 'ressenti' => '', 'lieu_activite' => '', 'notes_activite' => '', 'type_sortie' => 'endurance',
                'fc_moyenne_bpm' => '', 'cadence_moyenne_rpm' => '', 'puissance_moyenne_w' => '', 'meteo' => ''
            ];
            if ($method === 'POST') {
                foreach (array_keys($form) as $champ) $form[$champ] = is_string($_POST[$champ] ?? null) ? trim($_POST[$champ]) : '';
                $token = $_POST['csrf_token'] ?? '';
                if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) { http_response_code(403); $errors[] = 'Le formulaire a expiré.'; }
                if (!preg_match('/^.{1,150}$/us', $form['titre_activite'])) $errors[] = 'Titre : 1 à 150 caractères.';
                $saisieDate = $form['date'] . ' ' . $form['heure'];
                $date = preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $saisieDate) ? DateTimeImmutable::createFromFormat('!Y-m-d H:i', $saisieDate, $fuseau) : false;
                if (!$date || $date->format('Y-m-d H:i') !== $saisieDate || $form['date'] < '1900-01-01' || $date > $now) $errors[] = 'Date et heure invalides ou futures.';
                $duree = (int) $form['duration_hours'] * 60 + (int) $form['duration_minutes'];
                if (!ctype_digit($form['duration_hours']) || !ctype_digit($form['duration_minutes']) || (int) $form['duration_hours'] > 167 || (int) $form['duration_minutes'] > 59 || $duree <= 0) $errors[] = 'Durée positive : 0 à 167 heures, 0 à 59 minutes.';
                $form['distance_km'] = str_replace(',', '.', $form['distance_km']);
                if (!preg_match('/^\d{1,4}(\.\d{1,2})?$/', $form['distance_km']) || (float) $form['distance_km'] > 9999.99) $errors[] = 'Distance : 0 à 9 999,99 km, deux décimales maximum.';
                // DECIMAL(5,2) accepte au maximum 999,99 km/h : valider aussi le résultat calculé.
                if ($duree > 0 && round((float) $form['distance_km'] * 60 / $duree, 2) > 999.99) $errors[] = 'La vitesse calculée dépasse la limite de 999,99 km/h.';
                foreach (['denivele_m' => 65535, 'fc_moyenne_bpm' => 255, 'cadence_moyenne_rpm' => 255, 'puissance_moyenne_w' => 65535, 'ressenti' => 5, 'rpe' => 10] as $champ => $maximum) {
                    $minimum = in_array($champ, ['ressenti', 'rpe', 'fc_moyenne_bpm'], true) ? 1 : 0;
                    if ($form[$champ] !== '' && (!ctype_digit($form[$champ]) || (int) $form[$champ] < $minimum || (int) $form[$champ] > $maximum)) $errors[] = $champ . ' : valeur attendue entre ' . $minimum . ' et ' . $maximum . '.';
                }
                foreach (['lieu_activite' => 150, 'meteo' => 50, 'notes_activite' => 10000] as $champ => $maximum) {
                    if (!preg_match('/^.{0,' . $maximum . '}$/us', $form[$champ])) $errors[] = $champ . ' : ' . $maximum . ' caractères maximum.';
                }
                if (!isset($typesSortie[$form['type_sortie']])) $errors[] = 'Type de sortie invalide.';
                if ($errors === []) {
                    $activite = $form;
                    $activite['date_activite'] = $date->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
                    $activite['duree_min'] = $duree;
                    insertSortieCyclisme($pdo, $id, $activite, $form);
                    $_SESSION['activity_saved'] = true;
                    header('Location: /activites', true, 303); exit;
                }
                if (http_response_code() !== 403) http_response_code(422);
            }
            $title = 'Ajouter une sortie cycliste'; $template = 'Views/Activities/pageAddActivity.php';
        }
    } catch (Throwable $e) {
        error_log($e->getMessage()); http_response_code(503);
        $title = 'Activités temporairement indisponibles'; $template = 'Views/Errors/http.php';
    }
    require_once('Views/base.php');
