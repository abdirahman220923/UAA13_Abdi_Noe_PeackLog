<?php // Formulaire d'ajout d'une sortie cycliste. Les valeurs sont préparées par activityController.php. ?>
<section class="profile-page">
    <h1>Ajouter une sortie cycliste</h1>
    <p>Les heures sont celles de Bruxelles. La date est enregistrée en UTC dans la base.</p>
    <?php require('Views/User/formErrors.php'); ?>

    <form action="/activites/ajouter" method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <fieldset>
            <legend>Informations générales</legend>
            <div class="profile-grid">
                <div class="espace">
                    <label for="titre_activite">Titre</label>
                    <input type="text" name="titre_activite" id="titre_activite" maxlength="150" required
                           value="<?= htmlspecialchars($form['titre_activite'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" min="1900-01-01" max="<?= $now->format('Y-m-d') ?>" required
                           value="<?= htmlspecialchars($form['date'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="heure">Heure de départ</label>
                    <input type="time" name="heure" id="heure" required
                           value="<?= htmlspecialchars($form['heure'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="lieu_activite">Lieu (facultatif)</label>
                    <input type="text" name="lieu_activite" id="lieu_activite" maxlength="150"
                           value="<?= htmlspecialchars($form['lieu_activite'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="type_sortie">Type de sortie</label>
                    <select name="type_sortie" id="type_sortie">
                        <?php foreach ($typesSortie as $code => $label): ?>
                            <option value="<?= $code ?>" <?php if ($form['type_sortie'] === $code): ?>selected<?php endif; ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend>Mesures de la sortie</legend>
            <div class="profile-grid">
                <div class="espace">
                    <label for="duration_hours">Durée : heures</label>
                    <input type="number" name="duration_hours" id="duration_hours" min="0" max="167" step="1" required
                           value="<?= htmlspecialchars($form['duration_hours'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="duration_minutes">Durée : minutes</label>
                    <input type="number" name="duration_minutes" id="duration_minutes" min="0" max="59" step="1" required
                           value="<?= htmlspecialchars($form['duration_minutes'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="distance_km">Distance (km)</label>
                    <input type="number" name="distance_km" id="distance_km" min="0" max="9999.99" step="0.01" required
                           value="<?= htmlspecialchars($form['distance_km'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="denivele_m">Dénivelé positif (m, facultatif)</label>
                    <input type="number" name="denivele_m" id="denivele_m" min="0" max="65535" step="1"
                           value="<?= htmlspecialchars($form['denivele_m'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="fc_moyenne_bpm">FC moyenne (bpm, facultatif)</label>
                    <input type="number" name="fc_moyenne_bpm" id="fc_moyenne_bpm" min="1" max="255" step="1"
                           value="<?= htmlspecialchars($form['fc_moyenne_bpm'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="cadence_moyenne_rpm">Cadence moyenne (rpm, facultatif)</label>
                    <input type="number" name="cadence_moyenne_rpm" id="cadence_moyenne_rpm" min="0" max="255" step="1"
                           value="<?= htmlspecialchars($form['cadence_moyenne_rpm'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="puissance_moyenne_w">Puissance moyenne (W, facultatif)</label>
                    <input type="number" name="puissance_moyenne_w" id="puissance_moyenne_w" min="0" max="65535" step="1"
                           value="<?= htmlspecialchars($form['puissance_moyenne_w'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="espace">
                    <label for="meteo">Météo (facultatif)</label>
                    <input type="text" name="meteo" id="meteo" maxlength="50"
                           value="<?= htmlspecialchars($form['meteo'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>
            <p>
                Vitesse moyenne :
                <output id="average_speed" for="distance_km duration_hours duration_minutes" aria-live="polite">— km/h</output><br>
                <small>Distance ÷ durée totale, pauses comprises.</small>
            </p>
        </fieldset>

        <fieldset>
            <legend>Sensations et notes (facultatif)</legend>
            <div class="profile-grid">
                <div class="espace">
                    <label for="rpe">Difficulté de l’effort : 1 facile, 10 maximal</label>
                    <select name="rpe" id="rpe">
                        <option value="">Non renseigné</option>
                        <?php for ($score = 1; $score <= 10; $score++): ?>
                            <option value="<?= $score ?>" <?php if ($form['rpe'] === (string) $score): ?>selected<?php endif; ?>>
                                <?= $score ?> / 10
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="espace">
                    <label for="ressenti">Ressenti : 1 mauvais, 5 excellent</label>
                    <select name="ressenti" id="ressenti">
                        <option value="">Non renseigné</option>
                        <?php for ($score = 1; $score <= 5; $score++): ?>
                            <option value="<?= $score ?>" <?php if ($form['ressenti'] === (string) $score): ?>selected<?php endif; ?>>
                                <?= $score ?> / 5
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <div class="espace">
                <label for="notes_activite">Notes</label>
                <textarea name="notes_activite" id="notes_activite" rows="5" maxlength="10000"><?= htmlspecialchars($form['notes_activite'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
        </fieldset>

        <div class="profile-actions">
            <button type="submit">Enregistrer ma sortie</button>
            <a href="/activites">Annuler</a>
        </div>
    </form>
</section>
