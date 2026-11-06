<?php use WebApp\Services\UrlService; ?>
<div class="box">
    <?php require __DIR__."/../flash.php" ?>
    <form action="<?= UrlService::generateUrl("authentification", "motdepasse/confirmer") ?>" method="POST">
        <div class="field">
            <label class="label" for="nouveauMotDePasse">Nouveau mot de passe</label>
            <input class="input" type="password" id="nouveauMotDePasse" name="nouveauMotDePasse" placeholder="12 caractères min., Maj, min, chiffre, symbole" minlength="12" required>
        </div>
        <div class="field">
            <label class="label" for="confirmation">Confirmation du mot de passe</label>
            <input class="input" type="password" id="confirmation" name="confirmation" required>
        </div>
        <div class="control mt-5">
            <button class="button is-primary is-fullwidth" type="submit">
                Changer de mot de passe
            </button>
        </div>
    </form>
</div>