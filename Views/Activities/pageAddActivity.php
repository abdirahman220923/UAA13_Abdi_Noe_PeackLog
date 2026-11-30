<?php
/*
 * Formulaire cycliste : activityController.php fournit $activityForm, $errors et $activityTypes.
 * Les attributs name correspondent aux clés lues dans POST ; PHP refait les contrôles HTML.
 * Sur erreur, les valeurs sont réaffichées et échappées pour rester du texte.
 */
?>
<section class="activity-page">
    <h1>Ajouter une sortie cycliste</h1>
    <p>Enregistre une sortie réalisée. Les heures sont celles de Bruxelles et l’activité reste privée.</p>
    <?php require('Views/User/formErrors.php'); ?>
    <form action="/activites/ajouter" method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <fieldset>
            <legend>La sortie</legend>
            <div class="profile-grid">
                <div class="espace">
                    <label for="title">Titre</label>
                    <input type="text" name="title" id="title" maxlength="150" value="<?= htmlspecialchars($activityForm['title'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="espace">
                    <label for="activity_type">Type de sortie</label>
                    <select name="activity_type" id="activity_type" required>
                        <?php foreach ($activityTypes as $code => $label): ?>
                            <option value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>" <?= $activityForm['activity_type'] === $code ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="espace">
                    <label for="activity_date">Date</label>
                    <input type="date" name="activity_date" id="activity_date" min="1900-01-01" max="<?= $now->format('Y-m-d') ?>" value="<?= htmlspecialchars($activityForm['activity_date'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="espace">
                    <label for="start_time">Heure de départ</label>
                    <input type="time" name="start_time" id="start_time" value="<?= htmlspecialchars($activityForm['start_time'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>
        </fieldset>
        <fieldset>
            <legend>Durée et distance</legend>
            <div class="profile-grid">
                <?php /* Deux champs lisibles pour l'utilisateur ; le contrôleur calcule duration_s. */ ?>
                <div class="espace">
                    <label for="duration_hours">Durée : heures</label>
                    <input type="number" name="duration_hours" id="duration_hours" min="0" max="167" step="1" value="<?= htmlspecialchars($activityForm['duration_hours'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="espace">
                    <label for="duration_minutes">Durée : minutes</label>
                    <input type="number" name="duration_minutes" id="duration_minutes" min="0" max="59" step="1" value="<?= htmlspecialchars($activityForm['duration_minutes'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="espace">
                    <label for="distance_km">Distance (km)</label>
                    <input type="number" name="distance_km" id="distance_km" min="0" max="10000" step="0.01" value="<?= htmlspecialchars($activityForm['distance_km'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="espace">
                    <label for="elevation_gain_m">Dénivelé positif (m, facultatif)</label>
                    <input type="number" name="elevation_gain_m" id="elevation_gain_m" min="0" max="100000" step="1" value="<?= htmlspecialchars($activityForm['elevation_gain_m'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>
        </fieldset>
        <?php /* Aperçu calculé par JavaScript ; aucune vitesse saisie n'est enregistrée en base. */ ?>
        <p>Vitesse moyenne : <output id="average_speed" for="distance_km duration_hours duration_minutes" aria-live="polite">— km/h</output><br>
            <small>Calculée sur la durée totale renseignée, pauses comprises.</small>
        </p>
        <fieldset>
            <legend>Sensations et notes (facultatif)</legend>
            <div class="profile-grid">
                <div class="espace">
                    <label for="perceived_exertion">Difficulté de l’effort</label>
                    <select name="perceived_exertion" id="perceived_exertion" aria-describedby="effort-help">
                        <option value="">Non renseignée</option>
                        <?php for ($score = 1; $score <= 10; $score++): ?>
                            <option value="<?= $score ?>" <?= $activityForm['perceived_exertion'] === (string) $score ? 'selected' : '' ?>><?= $score ?> / 10</option>
                        <?php endfor; ?>
                    </select>
                    <small id="effort-help">1 : très facile — 10 : effort maximal.</small>
                </div>
                <div class="espace">
                    <label for="feeling">Ressenti général</label>
                    <select name="feeling" id="feeling" aria-describedby="feeling-help">
                        <option value="">Non renseigné</option>
                        <?php for ($score = 1; $score <= 10; $score++): ?>
                            <option value="<?= $score ?>" <?= $activityForm['feeling'] === (string) $score ? 'selected' : '' ?>><?= $score ?> / 10</option>
                        <?php endfor; ?>
                    </select>
                    <small id="feeling-help">1 : très mauvaises sensations — 10 : excellentes sensations.</small>
                </div>
            </div>
            <div class="espace activity-notes-field">
                <label for="notes">Notes</label>
                <textarea name="notes" id="notes" rows="5" maxlength="10000"><?= htmlspecialchars($activityForm['notes'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
        </fieldset>
        <div class="profile-actions">
            <button type="submit">Enregistrer ma sortie</button>
            <a href="/activites">Annuler</a>
        </div>
    </form>
</section>
