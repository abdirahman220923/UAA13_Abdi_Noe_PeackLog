<?php
    // Variables préparées par activityController.php.
    /** @var int $total */
    /** @var array<object> $activites */
    /** @var array<string, string> $typesSortie */
    /** @var int $page */
    /** @var int $pages */
?>
<section class="profile-page">
    <h1>Mes activités</h1>
    <p><?= $total ?> activité(s) enregistrée(s).</p>
    <p><a class="button-link" href="/activites/ajouter">Ajouter une sortie cycliste</a></p>

    <?php if (!empty($_SESSION['activity_saved'])): ?>
        <p class="form-success" role="status">Ta sortie a bien été enregistrée.</p>
        <?php unset($_SESSION['activity_saved']); ?>
    <?php endif; ?>

    <?php if ($activites === []): ?>
        <p>Tu n’as pas encore d’activité. Ajoute ta première sortie.</p>
    <?php endif; ?>

    <?php foreach ($activites as $activite): ?>
        <article class="activity-card">
            <p class="eyebrow">
                <?= htmlspecialchars($activite->nom_sport, ENT_QUOTES, 'UTF-8') ?>
                <?php if ($activite->type_sortie): ?>
                    <?php
                        $typeAffiche = $activite->type_sortie;
                        if (isset($typesSortie[$typeAffiche])) {
                            $typeAffiche = $typesSortie[$typeAffiche];
                        }
                    ?>
                    · <?= htmlspecialchars($typeAffiche, ENT_QUOTES, 'UTF-8') ?>
                <?php endif; ?>
            </p>

            <h2><?= htmlspecialchars($activite->titre_activite, ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($activite->date_affichee, ENT_QUOTES, 'UTF-8') ?></p>

            <?php if ($activite->lieu_activite !== null && $activite->lieu_activite !== ''): ?>
                <p>Lieu : <?= htmlspecialchars($activite->lieu_activite, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <dl class="profile-details">
                <dt>Durée</dt>
                <dd><?= intdiv((int) $activite->duree_min, 60) ?> h <?= sprintf('%02d', (int) $activite->duree_min % 60) ?> min</dd>

                <?php if ($activite->distance_km !== null): ?>
                    <dt>Distance</dt>
                    <dd><?= number_format((float) $activite->distance_km, 2, ',', ' ') ?> km</dd>
                    <dt>Vitesse moyenne</dt>
                    <dd><?= number_format($activite->vitesse, 2, ',', ' ') ?> km/h</dd>
                <?php endif; ?>

                <?php if ($activite->denivele_m !== null): ?>
                    <dt>Dénivelé positif</dt>
                    <dd><?= (int) $activite->denivele_m ?> m</dd>
                <?php endif; ?>

                <?php if ($activite->fc_moyenne_bpm !== null): ?>
                    <dt>FC moyenne</dt>
                    <dd><?= (int) $activite->fc_moyenne_bpm ?> bpm</dd>
                <?php endif; ?>

                <?php if ($activite->cadence_moyenne_rpm !== null): ?>
                    <dt>Cadence moyenne</dt>
                    <dd><?= (int) $activite->cadence_moyenne_rpm ?> rpm</dd>
                <?php endif; ?>

                <?php if ($activite->puissance_moyenne_w !== null): ?>
                    <dt>Puissance moyenne</dt>
                    <dd><?= (int) $activite->puissance_moyenne_w ?> W</dd>
                <?php endif; ?>

                <?php if ($activite->rpe !== null): ?>
                    <dt>Difficulté</dt>
                    <dd><?= (int) $activite->rpe ?> / 10</dd>
                <?php endif; ?>

                <?php if ($activite->ressenti !== null): ?>
                    <dt>Ressenti</dt>
                    <dd><?= (int) $activite->ressenti ?> / 5</dd>
                <?php endif; ?>

            </dl>

            <?php if ($activite->meteo !== null && $activite->meteo !== ''): ?>
                <p>Météo : <?= htmlspecialchars($activite->meteo, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php // Échapper le texte avant nl2br permet de garder les retours à la ligne sans afficher du HTML saisi. ?>
            <?php if ($activite->notes_activite !== null && $activite->notes_activite !== ''): ?>
                <details>
                    <summary>Notes</summary>
                    <p class="activity-notes"><?= nl2br(htmlspecialchars($activite->notes_activite, ENT_QUOTES, 'UTF-8')) ?></p>
                </details>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>

    <?php if ($pages > 1): ?>
        <nav class="profile-actions" aria-label="Pagination des activités">
            <?php if ($page > 1): ?>
                <a href="/activites?page=<?= $page - 1 ?>">Page précédente</a>
            <?php endif; ?>
            <span>Page <?= $page ?> sur <?= $pages ?></span>
            <?php if ($page < $pages): ?>
                <a href="/activites?page=<?= $page + 1 ?>">Page suivante</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
