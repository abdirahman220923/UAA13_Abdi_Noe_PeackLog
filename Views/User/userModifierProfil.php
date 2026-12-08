<?php /* Un seul formulaire : profil sportif au premier passage, puis compte + sport en modification. */ ?>
<section class="profile-page">
    <h1><?= $modifierCompte ? 'Modifier mon profil' : 'Compléter mon profil sportif' ?></h1>
    <?php require('Views/User/formErrors.php'); ?>
    <form action="<?= $modifierCompte ? '/profil/modifier' : '/profil' ?>" method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($modifierCompte): ?>
            <fieldset><legend>Informations du compte</legend><div class="profile-grid">
                <?php foreach (['prenom_utilisateur' => 'Prénom', 'nom_utilisateur' => 'Nom', 'email' => 'Adresse e-mail'] as $champ => $label): ?>
                    <div class="espace"><label for="<?= $champ ?>"><?= $label ?></label>
                        <input type="<?= $champ === 'email' ? 'email' : 'text' ?>" id="<?= $champ ?>" name="<?= $champ ?>" maxlength="<?= $champ === 'email' ? 255 : 50 ?>" value="<?= htmlspecialchars($compte[$champ], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                <?php endforeach; ?>
            </div></fieldset>
            <fieldset><legend>Changer de mot de passe (facultatif)</legend>
                <p>Laisse ces champs vides pour conserver ton mot de passe.</p>
                <div class="profile-grid">
                    <div class="espace"><label for="current_password">Mot de passe actuel</label><input type="password" name="current_password" id="current_password" autocomplete="current-password"></div>
                    <div class="espace"><label for="new_password">Nouveau mot de passe</label><input type="password" name="new_password" id="new_password" minlength="4" autocomplete="new-password"></div>
                    <div class="espace"><label for="confirmation">Confirmation</label><input type="password" name="confirmation" id="confirmation" minlength="4" autocomplete="new-password"></div>
                </div>
            </fieldset>
        <?php endif; ?>
        <fieldset><legend>Informations sportives générales</legend><div class="profile-grid">
            <div class="espace"><label for="date_naissance">Date de naissance</label><input type="date" name="date_naissance" id="date_naissance" min="1900-01-01" max="<?= (new DateTimeImmutable($today))->modify('-1 day')->format('Y-m-d') ?>" value="<?= htmlspecialchars($profil['date_naissance'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="espace"><label for="poids_kg">Poids (kg)</label><input type="number" name="poids_kg" id="poids_kg" min="0.01" max="999.99" step="0.01" value="<?= htmlspecialchars($profil['poids_kg'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="espace"><label for="taille_cm">Taille (cm)</label><input type="number" name="taille_cm" id="taille_cm" min="50" max="300" value="<?= htmlspecialchars($profil['taille_cm'], ENT_QUOTES, 'UTF-8') ?>" required></div>
        </div></fieldset>
        <fieldset><legend>Mes sports</legend>
            <p>Choisis au moins un sport. Le niveau et la fréquence sont propres à chaque sport.</p>
            <?php if ($catalogueSports === []): ?><p>Le catalogue des sports est vide : importer les données de référence.</p><?php endif; ?>
            <?php foreach ($catalogueSports as $sport => $detail): ?>
                <label class="checkbox-label"><input type="checkbox" name="sports[]" value="<?= (int) $sport ?>" data-sport-toggle="<?= (int) $sport ?>" <?= isset($pratiques[$sport]) ? 'checked' : '' ?>> <?= htmlspecialchars($detail['nom_sport'], ENT_QUOTES, 'UTF-8') ?></label>
            <?php endforeach; ?>
        </fieldset>
        <?php /* PRATIQUER impose un niveau par sport ; la fréquence peut rester vide en base. */ ?>
        <?php foreach ($catalogueSports as $sport => $detail): ?>
            <fieldset data-sport-fields="<?= (int) $sport ?>"><legend><?= htmlspecialchars($detail['nom_sport'], ENT_QUOTES, 'UTF-8') ?></legend><div class="profile-grid">
                <div class="espace"><label for="niveau_<?= (int) $sport ?>">Niveau</label>
                    <select id="niveau_<?= (int) $sport ?>" name="niveaux[<?= (int) $sport ?>]">
                        <?php foreach ($niveaux as $code => $label): ?><option value="<?= $code ?>" <?= ($pratiques[$sport]['niveau'] ?? 'debutant') === $code ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="espace"><label for="frequence_<?= (int) $sport ?>">Séances par semaine (facultatif)</label><input type="number" id="frequence_<?= (int) $sport ?>" name="frequences[<?= (int) $sport ?>]" min="0" max="21" value="<?= htmlspecialchars((string) ($pratiques[$sport]['frequence_hebdomadaire'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></div>
            </div></fieldset>
        <?php endforeach; ?>
        <div class="profile-actions"><button type="submit">Enregistrer mon profil</button><a href="<?= $profilComplet ? '/profil' : '/home' ?>">Annuler</a></div>
    </form>
</section>
