<?php
use WebApp\Services\UrlService;
?>
<div class="box">
    <form action="<?= UrlService::generateUrl("authentification", "motdepasse/confirmer") ?>" method="POST">

        <div class="field">
            <label class="label" for="nouveauMotDePasse">Nouveau mot de passe</label>
            <input class="input" type="password" id="nouveauMotDePasse" name="nouveauMotDePasse" required>
        </div>

        <div class="field">
            <label class="label" for="confirmation">Confirmation du mot de passe</label>
            <input class="input" type="password" id="confirmation" name="confirmation" required>
        </div>

        <div class="control mt-5">
            <button class="button is-primary is-fullwidth">
                Changer de mot de passe
            </button>
        </div>
    </form>
</div>