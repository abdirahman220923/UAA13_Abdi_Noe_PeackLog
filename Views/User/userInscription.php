<?php /* POST /inscription : seuls les champs d'identité prévus dans UTILISATEUR sont demandés ici. */ ?>
<section class="auth-page">
    <h1>Créer un compte</h1>
    <?php require('Views/User/formErrors.php'); ?>
    <form action="/inscription" method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <?php foreach (['prenom_utilisateur' => 'Prénom', 'nom_utilisateur' => 'Nom', 'email' => 'Adresse e-mail'] as $champ => $label): ?>
            <div class="espace">
                <label for="<?= $champ ?>"><?= $label ?></label>
                <input type="<?= $champ === 'email' ? 'email' : 'text' ?>" id="<?= $champ ?>" name="<?= $champ ?>" maxlength="<?= $champ === 'email' ? 255 : 50 ?>" autocomplete="<?= $champ === 'email' ? 'username' : ($champ === 'prenom_utilisateur' ? 'given-name' : 'family-name') ?>" value="<?= htmlspecialchars($compte[$champ], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
        <?php endforeach; ?>
        <?php /* Jamais de value sur les mots de passe : ils ne sont pas réaffichés après une erreur. */ ?>
        <div class="espace"><label for="password">Mot de passe (4 caractères minimum)</label><input type="password" name="password" id="password" minlength="4" autocomplete="new-password" required></div>
        <div class="espace"><label for="confirmation">Confirmer le mot de passe</label><input type="password" name="confirmation" id="confirmation" minlength="4" autocomplete="new-password" required></div>
        <button type="submit">Créer mon compte</button>
    </form>
    <p>Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
</section>
