<?php /* Le modèle filtre le propriétaire ; la vue ne reçoit jamais les activités des autres comptes. */ ?>
<section class="profile-page">
    <h1>Mes activités</h1>
    <p><?= $total ?> activité(s) enregistrée(s).</p>
    <p><a class="button-link" href="/activites/ajouter">Ajouter une sortie cycliste</a></p>
    <?php if (!empty($_SESSION['activity_saved'])): ?><p class="form-success" role="status">Ta sortie a bien été enregistrée.</p><?php unset($_SESSION['activity_saved']); endif; ?>
    <?php if ($activites === []): ?><p>Tu n’as pas encore d’activité. Ajoute ta première sortie.</p><?php endif; ?>
    <?php foreach ($activites as $activite): ?>
        <article class="activity-card">
            <p class="eyebrow"><?= htmlspecialchars($activite->nom_sport, ENT_QUOTES, 'UTF-8') ?><?php if ($activite->type_sortie): ?> · <?= htmlspecialchars($typesSortie[$activite->type_sortie] ?? $activite->type_sortie, ENT_QUOTES, 'UTF-8') ?><?php endif; ?></p>
            <h2><?= htmlspecialchars($activite->titre_activite, ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($activite->date_affichee, ENT_QUOTES, 'UTF-8') ?></p>
            <?php if ($activite->lieu_activite !== null && $activite->lieu_activite !== ''): ?><p>Lieu : <?= htmlspecialchars($activite->lieu_activite, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <dl class="profile-details">
                <dt>Durée</dt><dd><?= intdiv((int) $activite->duree_min, 60) ?> h <?= sprintf('%02d', (int) $activite->duree_min % 60) ?> min</dd>
                <?php if ($activite->distance_km !== null): ?>
                    <dt>Distance</dt><dd><?= number_format((float) $activite->distance_km, 2, ',', ' ') ?> km</dd>
                    <dt>Vitesse moyenne</dt><dd><?= number_format($activite->vitesse, 2, ',', ' ') ?> km/h</dd>
                <?php endif; ?>
                <?php foreach (['denivele_m' => ['Dénivelé positif', 'm'], 'fc_moyenne_bpm' => ['FC moyenne', 'bpm'], 'cadence_moyenne_rpm' => ['Cadence moyenne', 'rpm'], 'puissance_moyenne_w' => ['Puissance moyenne', 'W'], 'rpe' => ['Difficulté', '/ 10'], 'ressenti' => ['Ressenti', '/ 5']] as $champ => $options): ?>
                    <?php if ($activite->$champ !== null): ?><dt><?= $options[0] ?></dt><dd><?= (int) $activite->$champ ?> <?= $options[1] ?></dd><?php endif; ?>
                <?php endforeach; ?>
            </dl>
            <?php if ($activite->meteo !== null && $activite->meteo !== ''): ?><p>Météo : <?= htmlspecialchars($activite->meteo, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <?php /* Échapper avant nl2br : garder les sauts de ligne sans exécuter le HTML saisi. */ ?>
            <?php if ($activite->notes_activite !== null && $activite->notes_activite !== ''): ?><details><summary>Notes</summary><p class="activity-notes"><?= nl2br(htmlspecialchars($activite->notes_activite, ENT_QUOTES, 'UTF-8')) ?></p></details><?php endif; ?>
        </article>
    <?php endforeach; ?>
    <?php if ($pages > 1): ?><nav class="profile-actions" aria-label="Pagination des activités">
        <?php if ($page > 1): ?><a href="/activites?page=<?= $page - 1 ?>">Page précédente</a><?php endif; ?>
        <span>Page <?= $page ?> sur <?= $pages ?></span>
        <?php if ($page < $pages): ?><a href="/activites?page=<?= $page + 1 ?>">Page suivante</a><?php endif; ?>
    </nav><?php endif; ?>
</section>
