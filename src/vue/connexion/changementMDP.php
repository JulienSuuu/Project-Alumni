<?php

use WebApp\Lib\Session;
use WebApp\Services\UrlService;

$session = Session::getInstance();
$erreurs = $erreurs ?? $session->getOrNull('errors') ?? [];
$session->unset('errors');
?>
<div class="box">
    <?php require __DIR__."/../flash.php" ?>
    <form id="form" action="<?= UrlService::generateUrl("authentification", "motdepasse/confirmer") ?>" method="POST">
        <div class="field">
            <label class="label" for="nouveauMotDePasse">Nouveau mot de passe</label>
            <div class="control">
                <input class="input <?= isset($erreurs['nouveauMotDePasse']) ? 'is-danger' : '' ?>"
                       type="password" id="nouveauMotDePasse" name="nouveauMotDePasse"
                       placeholder="12 caractères min., Maj, min, chiffre, symbole" minlength="12" required>
            </div>
            <?php if (isset($erreurs['nouveauMotDePasse'])): ?>
                <p class="help is-danger"><?= htmlspecialchars($erreurs['nouveauMotDePasse'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <div class="field">
            <label class="label" for="confirmation">Confirmation du mot de passe</label>
            <div class="control">
                <input class="input <?= isset($erreurs['confirmation']) ? 'is-danger' : '' ?>"
                       type="password" id="confirmation" name="confirmation" required>
            </div>
            <?php if (isset($erreurs['confirmation'])): ?>
                <p class="help is-danger"><?= htmlspecialchars($erreurs['confirmation'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <div class="control mt-5">
            <button id="btnSubmit" class="button is-primary is-fullwidth" type="submit">
                Changer de mot de passe
            </button>
        </div>
    </form>

    <script type="module" src="/js/buttonSubmitMain.js"></script>
</div>