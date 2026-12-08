<section class="welcome" aria-labelledby="welcome-title">
    <p class="eyebrow">Entraînement · Suivi · Progression</p>
    <h1 id="welcome-title">Bienvenue sur PeackLog</h1>
    <p>Ton espace pour organiser tes entraînements et suivre ta progression.</p>
    <?php if (isset($_SESSION['user']['id_utilisateur'])): ?>
        <p><a class="button-link" href="/activites/ajouter">Ajouter une sortie cycliste</a></p>
        <p><a href="/activites">Mes activités</a> · <a href="/profil">Mon profil</a></p>
    <?php else: ?>
        <p><a href="/inscription">Créer un compte</a> ou <a href="/connexion">se connecter</a> pour commencer.</p>
    <?php endif; ?>
</section>
