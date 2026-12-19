<?php
/**
 * @var View $view
 */

use WebApp\HTML\View;
use WebApp\Services\UrlService;

$view->addStyle("field.css");
$view->addStyle("connexion.css");
?>


<div class="connexion-full-container">
    <div class="connexion-split-card">
        <div class="columns is-gapless is-multiline connexion-columns">

            <div class="column is-6-desktop is-12-tablet connexion-form-pane p-6 is-flex is-flex-direction-column is-justify-content-center">
                <div class="connexion-form-inner">
                    <h1 class="title is-3 mb-1">Authentification à 2 facteurs</h1>
                    <p class="is-size-7 has-text-grey mb-5">
                        Code non reçu ?
                        <a href="<?= UrlService::generateUrl("authentification", "a2f/renvoyer") ?>" class="connexion-create-link">
                            Renvoyer un code
                        </a>
                    </p>
                    <form action="<?= UrlService::generateUrl("authentification", "a2f/valider") ?>" method="POST">
                        <div class="field mb-4">
                            <label class="label has-text-centered" for="code">Code de vérification</label>
                            <div class="control">
                                <input class="input" type="text" id="code" name="code" required>
                            </div>
                        </div>

                        <div class="field">
                            <div class="control">
                                <button id="btnSubmit" class="button is-primary connexion-submit-btn" type="submit">
                                    Valider le code
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php
            $heroImage = '/assets/hero-connexion.jpg';
            ?>
            <div class="column is-6-desktop is-12-tablet connexion-hero-pane p-6 is-flex is-flex-direction-column is-justify-content-center"
                 style="--hero-bg-image: url('<?= htmlspecialchars($heroImage, ENT_QUOTES, 'UTF-8') ?>');">
            </div>

        </div>
    </div>
</div>
<script type="module" src="/js/buttonSubmitMain.js"></script>