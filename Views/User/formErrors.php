<?php /* Bloc partagé des formulaires : $errors est une liste de messages préparée par le contrôleur. */ ?>
<?php /* role="alert" signale aussi les erreurs aux lecteurs d'écran. */ ?>
<?php if (!empty($errors)): ?>
    <div class="form-errors" role="alert">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
