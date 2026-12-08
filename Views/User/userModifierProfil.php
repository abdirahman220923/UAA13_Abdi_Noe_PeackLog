<?php
    // Le contrôleur prépare les liens du formulaire et la date maximale de naissance.
    /** @var string $title */
    /** @var string $actionProfil */
    /** @var string $retourProfil */
    /** @var string $dateNaissanceMax */
?>
<section class="profile-page">
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    <?php require('Views/User/formErrors.php'); ?>

    <form action="<?= $actionProfil ?>" method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <?php if ($modifierCompte): ?>
            <fieldset>
                <legend>Informations du compte</legend>
                <div class="profile-grid">
                    <div class="espace">
                        <label for="prenom_utilisateur">Prénom</label>
                        <input type="text" name="prenom_utilisateur" id="prenom_utilisateur" maxlength="50"
                               value="<?= htmlspecialchars($compte['prenom_utilisateur'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="espace">
                        <label for="nom_utilisateur">Nom</label>
                        <input type="text" name="nom_utilisateur" id="nom_utilisateur" maxlength="50"
                               value="<?= htmlspecialchars($compte['nom_utilisateur'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="espace">
                        <label for="email">Adresse e-mail</label>
                        <input type="email" name="email" id="email" maxlength="255"
                               value="<?= htmlspecialchars($compte['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Changer de mot de passe (facultatif)</legend>
                <p>Laisse ces champs vides pour conserver ton mot de passe.</p>
                <div class="profile-grid">
                    <div class="espace">
                        <label for="current_password">Mot de passe actuel</label>
                        <input type="password" name="current_password" id="current_password" autocomplete="current-password">
                    </div>
                    <div class="espace">
                        <label for="new_password">Nouveau mot de passe</label>
                        <input type="password" name="new_password" id="new_password" minlength="4" autocomplete="new-password">
                    </div>
                    <div class="espace">
                        <label for="confirmation">Confirmation</label>
                        <input type="password" name="confirmation" id="confirmation" minlength="4" autocomplete="new-password">
                    </div>
                </div>
            </fieldset>
        <?php endif; ?>

        <fieldset>
            <legend>Informations sportives générales</legend>
            <div class="profile-grid">
                <div class="espace">
                    <label for="date_naissance">Date de naissance</label>
                    <input type="date" name="date_naissance" id="date_naissance" min="1900-01-01" max="<?= $dateNaissanceMax ?>"
                           value="<?= htmlspecialchars($profil['date_naissance'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="espace">
                    <label for="poids_kg">Poids (kg)</label>
                    <input type="number" name="poids_kg" id="poids_kg" min="0.01" max="999.99" step="0.01"
                           value="<?= htmlspecialchars($profil['poids_kg'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="espace">
                    <label for="taille_cm">Taille (cm)</label>
                    <input type="number" name="taille_cm" id="taille_cm" min="50" max="300"
                           value="<?= htmlspecialchars($profil['taille_cm'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>
        </fieldset>

        <fieldset>
            <legend>Mes sports</legend>
            <p>Choisis au moins un sport. Le niveau et la fréquence sont propres à chaque sport.</p>
            <?php if ($catalogueSports === []): ?>
                <p>Le catalogue des sports est vide : importer les données de référence.</p>
            <?php endif; ?>

            <?php foreach ($catalogueSports as $sport => $detail): ?>
                <label class="checkbox-label">
                    <input type="checkbox" name="sports[]" value="<?= (int) $sport ?>" data-sport-toggle="<?= (int) $sport ?>"
                           <?php if (isset($pratiques[$sport])): ?>checked<?php endif; ?>>
                    <?= htmlspecialchars($detail['nom_sport'], ENT_QUOTES, 'UTF-8') ?>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <?php // Les sports viennent de la base : une boucle affiche les champs de chacun. ?>
        <?php foreach ($catalogueSports as $sport => $detail): ?>
            <?php
                $niveauChoisi = 'debutant';
                $frequence = '';
                if (isset($pratiques[$sport])) {
                    $niveauChoisi = $pratiques[$sport]['niveau'];
                    $frequence = (string) $pratiques[$sport]['frequence_hebdomadaire'];
                }
            ?>
            <fieldset data-sport-fields="<?= (int) $sport ?>">
                <legend><?= htmlspecialchars($detail['nom_sport'], ENT_QUOTES, 'UTF-8') ?></legend>
                <div class="profile-grid">
                    <div class="espace">
                        <label for="niveau_<?= (int) $sport ?>">Niveau</label>
                        <select id="niveau_<?= (int) $sport ?>" name="niveaux[<?= (int) $sport ?>]">
                            <?php foreach ($niveaux as $code => $label): ?>
                                <option value="<?= $code ?>" <?php if ($niveauChoisi === $code): ?>selected<?php endif; ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="espace">
                        <label for="frequence_<?= (int) $sport ?>">Séances par semaine (facultatif)</label>
                        <input type="number" id="frequence_<?= (int) $sport ?>" name="frequences[<?= (int) $sport ?>]" min="0" max="21"
                               value="<?= htmlspecialchars($frequence, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </fieldset>
        <?php endforeach; ?>

        <div class="profile-actions">
            <button type="submit">Enregistrer mon profil</button>
            <a href="<?= $retourProfil ?>">Annuler</a>
        </div>
    </form>
</section>
