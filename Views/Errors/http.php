<?php /* Vue d'erreur générique : le contrôleur définit le titre et le code HTTP avant de l'afficher. */ ?>
<section class="welcome">
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>La page demandée ne peut pas être affichée.</p>
    <a href="/home">Retour à l'accueil</a>
</section>
