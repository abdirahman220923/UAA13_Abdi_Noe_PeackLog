<?php
/*
 * Historique personnel, chargé par activityController.php.
 * La requête du modèle filtre par propriétaire : la vue ne reçoit pas les sorties des autres comptes.
 * Les unités de la base sont reconverties uniquement pour l'affichage.
 */
?>
<section class="activity-page">
    <div class="activity-page-heading">
        <div>
            <h1>Mes activités</h1>
            <p><?= $totalActivities ?> activité(s) enregistrée(s).</p>
        </div>
        <a class="button-link" href="/activites/ajouter">Ajouter une sortie cycliste</a>
    </div>
    <?php if (!empty($_SESSION['activity_saved'])): ?>
        <p class="form-success" role="status">Ta sortie a bien été enregistrée.</p>
        <?php unset($_SESSION['activity_saved']); ?>
    <?php endif; ?>
    <?php if ($activities === []): ?>
        <p class="activity-empty">Tu n’as pas encore d’activité. Ajoute ta première sortie pour commencer ton historique.</p>
    <?php else: ?>
        <div class="activity-list">
            <?php foreach ($activities as $activity): ?>
                <article class="activity-card">
                    <p class="eyebrow"><?= htmlspecialchars($activitySportLabels[$activity->sport] ?? $activity->sport, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($activityTypes[$activity->activity_type] ?? $activity->activity_type, ENT_QUOTES, 'UTF-8') ?></p>
                    <h2><?= htmlspecialchars($activity->title, ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="muted"><?= htmlspecialchars($activity->display_date, ENT_QUOTES, 'UTF-8') ?></p>
                    <dl class="activity-metrics">
                        <div><dt>Durée</dt><dd><?= intdiv((int) $activity->duration_s, 3600) ?> h <?= sprintf('%02d', intdiv((int) $activity->duration_s % 3600, 60)) ?> min<?php if ((int) $activity->duration_s % 60 !== 0): ?> <?= (int) $activity->duration_s % 60 ?> s<?php endif; ?></dd></div>
                        <div><dt>Distance</dt><dd><?= number_format((float) $activity->distance_m / 1000, 2, ',', ' ') ?> km</dd></div>
                        <div><dt>Vitesse moyenne</dt><dd><?= $activity->average_speed_kmh === null ? 'Non disponible' : number_format($activity->average_speed_kmh, 2, ',', ' ') . ' km/h' ?></dd></div>
                        <div><dt>Dénivelé positif</dt><dd><?= $activity->elevation_gain_m === null ? 'Non renseigné' : number_format((float) $activity->elevation_gain_m, 0, ',', ' ') . ' m' ?></dd></div>
                        <?php if ($activity->perceived_exertion !== null): ?>
                            <div><dt>Difficulté</dt><dd><?= (int) $activity->perceived_exertion ?> / 10</dd></div>
                        <?php endif; ?>
                        <?php if ($activity->feeling !== null): ?>
                            <div><dt>Ressenti</dt><dd><?= (int) $activity->feeling ?> / 10</dd></div>
                        <?php endif; ?>
                    </dl>
                    <?php if ($activity->notes !== null && $activity->notes !== ''): ?>
                        <?php /* Échapper avant nl2br : conserver les sauts de ligne sans interpréter du HTML saisi. */ ?>
                        <details>
                            <summary>Notes de la sortie</summary>
                            <p class="activity-notes"><?= nl2br(htmlspecialchars($activity->notes, ENT_QUOTES, 'UTF-8')) ?></p>
                        </details>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if ($totalPages > 1): ?>
            <nav class="activity-pagination" aria-label="Pages des activités">
                <?php if ($currentPage > 1): ?>
                    <a href="/activites?page=<?= $currentPage - 1 ?>" rel="prev">Page précédente</a>
                <?php endif; ?>
                <span>Page <?= $currentPage ?> sur <?= $totalPages ?></span>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="/activites?page=<?= $currentPage + 1 ?>" rel="next">Page suivante</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>
