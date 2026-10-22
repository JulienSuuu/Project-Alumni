<?php
use WebApp\Services\UrlService;
?>
<div class="box">
    <form action="<?= UrlService::generateUrl("authentification", "motdepasse/confirmer") ?>" method="POST">

        <div class = "field">
            <label class="label" for="nouveauMotDePasse">nouveau mot de passe</label>
            <input class="input" id="nouveauMotDePasse" name="nouveauMotDePasse">
        </div>

        <div class = "field">
            <label class="label" for="confirmation">Confirmation</label>
            <input class="input" id="confirmation" name="nouveauMotDePasse">
        </div>

        <div class="control">
            <button class="button is-primary is-fullwidth">
                Changer de mot de passe
            </button>
        </div>
    </form>
</div>