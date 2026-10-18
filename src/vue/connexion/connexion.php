<?php
use WebApp\Services\UrlService;
?>

<div class="columns is-centered mt-6">
    <div class="column is-four-fifths">
        <h1 class="title has-text-centered mb-5">Connexion</h1>

        <?php if (!empty($erreur)): ?>
            <div class="notification is-danger is-light">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="box">
            <form action="<?= UrlService::generateUrl("authentification", "authentifier") ?>" method="POST">
                <div class="field">
                    <label class="label" for="login">Adresse email</label>
                    <div class="control has-icons-left">
                        <input class="input" type="email" id="login" name="login" placeholder="prenom.nom@etu.umontpellier.fr" value="<?= htmlspecialchars($loginSaisi ?? '', ENT_QUOTES, 'UTF-8') ?>" maxlength="254" required>
                        <span class="icon is-small is-left">
                            <i class="fas fa-envelope"></i>
                        </span>
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="password">Mot de passe</label>
                    <div class="control has-icons-left">
                        <input class="input" type="password" id="password" name="password" placeholder="********" minlength="12" required>
                        <span class="icon is-small is-left">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                </div>

                <div class="field mt-5">
                    <div class="control">
                        <button class="button is-primary is-fullwidth" type="submit">
                            Se connecter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>