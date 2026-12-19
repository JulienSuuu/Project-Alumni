<?php

use WebApp\HTML\View;
use WebApp\Services\UrlService;

/**
 * @var View $view
 * @var array<string, string> $errors
 * @var string $loginSaisi
 */
$view->addStyle("field.css?v10");
$view->addStyle("connexion.css?v13");
?>

<div class="connexion-full-container">
    <div class="connexion-split-card">
        <div class="columns is-gapless is-multiline connexion-columns">

            <div class="column is-6-desktop is-12-tablet connexion-form-pane p-6 is-flex is-flex-direction-column is-justify-content-center">
                <div class="connexion-form-inner">
                    <h1 class="title is-3 mb-1">Connexion</h1>
                    <p class="is-size-7 has-text-grey mb-5">
                        Ancien étudiant ?
                        <a href="<?= UrlService::generateUrl("candidature", "formulaire") ?>" class="connexion-create-link">
                            Créer une candidature
                        </a>
                    </p>

                    <form id="form" action="<?= UrlService::generateUrl("authentification", "authentifier") ?>" method="POST">
                        <div class="field mb-4">
                            <label class="label" for="login">Adresse email</label>
                            <div class="control has-icons-left">
                                <input class="input <?= isset($errors['login']) ? 'is-danger' : '' ?>"
                                       type="email" id="login" name="login"
                                       placeholder="prenom.nom@etu.umontpellier.fr"
                                       value="<?= htmlspecialchars($loginSaisi ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                       maxlength="254" required>
                                <span class="icon is-small is-left">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>
                            <?php if (isset($errors['login'])): ?>
                                <p class="help is-danger mt-1"><?= htmlspecialchars($errors['login'], ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>
                        </div>


                        <?= $view->render("composants/passwordField", ['error' => $errors['password'] ?? null]) ?>


                        <div class="is-flex is-justify-content-flex-end mb-5">
                            <a href="#" class="is-size-7 has-text-grey connexion-forgot-link">
                                Mot de passe oublié ?
                            </a>
                        </div>

                        <div class="field">
                            <div class="control">
                                <button id="btnSubmit" class="button is-primary connexion-submit-btn" type="submit">
                                    Se connecter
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