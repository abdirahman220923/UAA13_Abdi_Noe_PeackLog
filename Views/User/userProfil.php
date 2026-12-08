<?php /* Récapitulatif : le bouton de modification est uniquement sur cette page. */ ?>
<section class="profile-page">
    <h1>Mon profil</h1>
    <?php if (!empty($_SESSION['profile_saved'])): ?><p class="form-success" role="status">Ton profil a bien été enregistré.</p><?php unset($_SESSION['profile_saved']); endif; ?>
    <p><a class="button-link" href="/profil/modifier">Modifier mon profil</a></p>
    <h2>Informations du compte</h2><dl class="profile-details">
        <?php foreach (['prenom_utilisateur' => 'Prénom', 'nom_utilisateur' => 'Nom', 'email' => 'Adresse e-mail'] as $champ => $label): ?><dt><?= $label ?></dt><dd><?= htmlspecialchars($compte[$champ], ENT_QUOTES, 'UTF-8') ?></dd><?php endforeach; ?>
    </dl>
    <h2>Profil sportif</h2><dl class="profile-details">
        <dt>Date de naissance</dt><dd><?= (new DateTimeImmutable($profil['date_naissance']))->format('d/m/Y') ?></dd>
        <dt>Poids</dt><dd><?= htmlspecialchars($profil['poids_kg'], ENT_QUOTES, 'UTF-8') ?> kg</dd>
        <dt>Taille</dt><dd><?= htmlspecialchars($profil['taille_cm'], ENT_QUOTES, 'UTF-8') ?> cm</dd>
    </dl>
    <h2>Sports pratiqués</h2>
    <?php foreach ($pratiques as $sport => $pratique): ?>
        <h3><?= htmlspecialchars($catalogueSports[$sport]['nom_sport'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p>Niveau : <?= htmlspecialchars($niveaux[$pratique['niveau']], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Fréquence : <?= $pratique['frequence_hebdomadaire'] === null ? 'non renseignée' : (int) $pratique['frequence_hebdomadaire'] . ' séance(s) par semaine' ?></p>
    <?php endforeach; ?>
    <a href="/home">Retour à l'accueil</a>
</section>
