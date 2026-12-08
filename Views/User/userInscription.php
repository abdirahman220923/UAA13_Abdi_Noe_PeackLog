<?php // Création du compte. Les informations sportives seront demandées après la connexion. ?>
<section class="auth-page">
    <h1>Créer un compte</h1>
    <?php require('Views/User/formErrors.php'); ?>

    <form action="/inscription" method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <div class="espace">
            <label for="prenom_utilisateur">Prénom</label>
            <input type="text" name="prenom_utilisateur" id="prenom_utilisateur" maxlength="50" autocomplete="given-name"
                   value="<?= htmlspecialchars($compte['prenom_utilisateur'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="espace">
            <label for="nom_utilisateur">Nom</label>
            <input type="text" name="nom_utilisateur" id="nom_utilisateur" maxlength="50" autocomplete="family-name"
                   value="<?= htmlspecialchars($compte['nom_utilisateur'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="espace">
            <label for="email">Adresse e-mail</label>
            <input type="email" name="email" id="email" maxlength="255" autocomplete="username"
                   value="<?= htmlspecialchars($compte['email'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <?php // Les mots de passe ne sont pas réaffichés après une erreur. ?>
        <div class="espace">
            <label for="password">Mot de passe (4 caractères minimum)</label>
            <input type="password" name="password" id="password" minlength="4" autocomplete="new-password" required>
        </div>

        <div class="espace">
            <label for="confirmation">Confirmer le mot de passe</label>
            <input type="password" name="confirmation" id="confirmation" minlength="4" autocomplete="new-password" required>
        </div>

        <button type="submit">Créer mon compte</button>
    </form>

    <p>Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
</section>
