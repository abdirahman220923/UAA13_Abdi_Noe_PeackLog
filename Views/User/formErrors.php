<?php /* Bloc partagé : le contrôleur prépare les erreurs, la vue les affiche comme du texte. */ ?>
<?php if (!empty($errors)): ?>
    <div class="form-errors" role="alert"><ul>
        <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
