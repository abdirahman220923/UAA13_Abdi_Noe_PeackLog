<?php // Le contrôleur vérifie l'e-mail et le mot de passe envoyés par ce formulaire. ?>
<section class="auth-page">
    <h1>Connexion</h1>

    <?php if (!empty($_SESSION['registration_success'])): ?>
        <p class="form-success" role="status">Ton compte est créé. Tu peux te connecter.</p>
        <?php unset($_SESSION['registration_success']); ?>
    <?php endif; ?>

    <?php require('Views/User/formErrors.php'); ?>

    <form action="/connexion" method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <div class="espace">
            <label for="email">Adresse e-mail</label>
            <input type="email" name="email" id="email" maxlength="255" autocomplete="username"
                   value="<?= htmlspecialchars($compte['email'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="espace">
            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" autocomplete="current-password" required>
        </div>

        <button type="submit">Se connecter</button>
    </form>

    <p><a href="/inscription">Créer un compte</a></p>
</section>
