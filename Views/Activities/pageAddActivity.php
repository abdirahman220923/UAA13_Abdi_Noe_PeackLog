<?php /* Formulaire vélo du nouveau MPD. Les noms des champs correspondent aux colonnes, sauf h/min. */ ?>
<section class="profile-page">
    <h1>Ajouter une sortie cycliste</h1>
    <p>Les heures sont celles de Bruxelles. La date est enregistrée en UTC dans la base.</p>
    <?php require('Views/User/formErrors.php'); ?>
    <form action="/activites/ajouter" method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <fieldset><legend>Informations générales</legend><div class="profile-grid">
            <div class="espace"><label for="titre_activite">Titre</label><input id="titre_activite" name="titre_activite" maxlength="150" value="<?= htmlspecialchars($form['titre_activite'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="espace"><label for="date">Date</label><input type="date" id="date" name="date" min="1900-01-01" max="<?= $now->format('Y-m-d') ?>" value="<?= htmlspecialchars($form['date'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="espace"><label for="heure">Heure de départ</label><input type="time" id="heure" name="heure" value="<?= htmlspecialchars($form['heure'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="espace"><label for="lieu_activite">Lieu (facultatif)</label><input id="lieu_activite" name="lieu_activite" maxlength="150" value="<?= htmlspecialchars($form['lieu_activite'], ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="espace"><label for="type_sortie">Type de sortie</label><select name="type_sortie" id="type_sortie">
                <?php foreach ($typesSortie as $code => $label): ?><option value="<?= $code ?>" <?= $form['type_sortie'] === $code ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?>
            </select></div>
        </div></fieldset>
        <fieldset><legend>Mesures de la sortie</legend><div class="profile-grid">
            <?php /* Limites liées au MPD : DECIMAL(6,2), SMALLINT UNSIGNED et TINYINT UNSIGNED. */ ?>
            <?php foreach ([
                'duration_hours' => ['Durée : heures', 0, 167, 1, true],
                'duration_minutes' => ['Durée : minutes', 0, 59, 1, true],
                'distance_km' => ['Distance (km)', 0, 9999.99, 0.01, true],
                'denivele_m' => ['Dénivelé positif (m, facultatif)', 0, 65535, 1, false],
                'fc_moyenne_bpm' => ['FC moyenne (bpm, facultatif)', 1, 255, 1, false],
                'cadence_moyenne_rpm' => ['Cadence moyenne (rpm, facultatif)', 0, 255, 1, false],
                'puissance_moyenne_w' => ['Puissance moyenne (W, facultatif)', 0, 65535, 1, false]
            ] as $champ => $options): ?>
                <div class="espace"><label for="<?= $champ ?>"><?= $options[0] ?></label><input type="number" id="<?= $champ ?>" name="<?= $champ ?>" min="<?= $options[1] ?>" max="<?= $options[2] ?>" step="<?= $options[3] ?>" value="<?= htmlspecialchars($form[$champ], ENT_QUOTES, 'UTF-8') ?>" <?= $options[4] ? 'required' : '' ?>></div>
            <?php endforeach; ?>
            <div class="espace"><label for="meteo">Météo (facultatif)</label><input name="meteo" id="meteo" maxlength="50" value="<?= htmlspecialchars($form['meteo'], ENT_QUOTES, 'UTF-8') ?>"></div>
        </div>
        <p>Vitesse moyenne : <output id="average_speed" for="distance_km duration_hours duration_minutes" aria-live="polite">— km/h</output><br><small>Distance ÷ durée totale, pauses comprises.</small></p>
        </fieldset>
        <fieldset><legend>Sensations et notes (facultatif)</legend><div class="profile-grid">
            <?php foreach (['rpe' => ['Difficulté de l’effort : 1 facile, 10 maximal', 10], 'ressenti' => ['Ressenti : 1 mauvais, 5 excellent', 5]] as $champ => $options): ?>
                <div class="espace"><label for="<?= $champ ?>"><?= $options[0] ?></label><select id="<?= $champ ?>" name="<?= $champ ?>"><option value="">Non renseigné</option>
                    <?php for ($score = 1; $score <= $options[1]; $score++): ?><option value="<?= $score ?>" <?= $form[$champ] === (string) $score ? 'selected' : '' ?>><?= $score ?> / <?= $options[1] ?></option><?php endfor; ?>
                </select></div>
            <?php endforeach; ?>
        </div><div class="espace"><label for="notes_activite">Notes</label><textarea id="notes_activite" name="notes_activite" rows="5" maxlength="10000"><?= htmlspecialchars($form['notes_activite'], ENT_QUOTES, 'UTF-8') ?></textarea></div></fieldset>
        <div class="profile-actions"><button type="submit">Enregistrer ma sortie</button><a href="/activites">Annuler</a></div>
    </form>
</section>
