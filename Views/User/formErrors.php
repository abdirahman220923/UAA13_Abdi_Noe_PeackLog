<?php // Les messages sont préparés par le contrôleur. Ce bloc est partagé entre les formulaires. ?>
<?php if (!empty($errors)): ?>
    <div class="form-errors" role="alert">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
