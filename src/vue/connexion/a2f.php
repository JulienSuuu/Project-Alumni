<div class="columns is-centered mt-6">
    <div class="column is-four-fifths">
        <h1 class="title has-text-centered">Authentification 2 facteurs</h1>

        <?php use WebApp\Services\UrlService;

        if (!empty($erreur)): ?>
            <div class="notification is-danger is-light">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="box">
            <form action="<?= UrlService::generateUrl("authentification", "a2f/valider") ?>" method="POST">
                <div class="field">
                    <label class="label has-text-centered" for="code">Entrez le code de vérification</label>
                    <div class="control has-icons-left">
                        <input class="input" type="text" id="code" name="code" required>
                    </div>
                </div>

                <div class="field mt-5">
                    <div class="control">
                        <button class="button is-primary is-fullwidth" type="submit">
                            Valider
                        </button>
                    </div>
                </div>

                <hr>

                <div class="has-text-centered">
                    <p class="is-size-7 has-text-grey mb-3">Vous n'avez pas reçu le mail ?</p>
                    <a href="<?= UrlService::generateUrl("authentification", "a2f/renvoyer") ?>" class="button is-link is-light is-fullwidth">
                        Renvoyer un code
                    </a>
                </div>
        </div>
    </div>
</div>
