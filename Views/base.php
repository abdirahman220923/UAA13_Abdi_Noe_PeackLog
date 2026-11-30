<?php
/*
 * Structure HTML commune à toutes les pages.
 * Le contrôleur fournit $title (titre de l'onglet) et $template (chemin de la page).
 * Les vues affichent les données préparées : elles ne lancent pas de requêtes SQL.
 * htmlspecialchars() affiche les valeurs comme du texte, même si elles contiennent du HTML.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Accueil', ENT_QUOTES, 'UTF-8') ?> — PeackLog</title>
    <link rel="stylesheet" href="/Assets/CSS/index.css">
    <?php /* defer attend que le HTML soit analysé avant de chercher les champs dans la page. */ ?>
    <script src="/Assets/JS/animation.js" defer></script>
</head>
<body>
    <header class="site-header">
        <?php require_once("Views/Components/header.php"); ?>
    </header>
    <main id="main-content" class="container">
        <?php /* Le chemin vient du contrôleur, jamais directement d'un paramètre de l'URL. */ ?>
        <?php require_once($template); ?>
    </main>
    <footer class="site-footer container">
        <?php require_once("Views/Components/footer.php"); ?>
    </footer>
</body>
</html>
