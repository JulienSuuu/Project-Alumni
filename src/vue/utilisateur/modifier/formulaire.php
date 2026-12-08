<?php

declare(strict_types=1);

use WebApp\HTML\Form\FormOptions;
use WebApp\HTML\Form\FormRenderer;
use WebApp\HTML\UiHelper as Ui;
use WebApp\HTML\View;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;
use WebApp\Services\UrlService;

/**
 * @var View $view
 * @var Utilisateur $user
 * @var PersonForm $form
 * @var FormOptions|null $formOptions
 * @var array<string, mixed> $erreurs
 * @var ?Closure $extra
 */

$erreurs ??= [];
$formOptions ??= new FormOptions();
$renderer = new FormRenderer();

$returnTarget = Session::getInstance()->getOrNullReturn('updateReturnTarget');
$view->addStyle("field.css");
ob_start();
?>
<div class="columns is-multiline">
    <div class="column is-half">
        <?= $renderer->renderField($form, 'nom', $formOptions, [
                'placeholder' => 'Votre nom',
        ]) ?>
    </div>
    <div class="column is-half">
        <?= $renderer->renderField($form, 'prenom', $formOptions, [
                'placeholder' => 'Votre prénom',
        ]) ?>
    </div>
    <div class="column is-half">
        <?= $renderer->renderField($form, 'numTel', $formOptions, [
                'placeholder' => '0765432109',
                '_icon' => 'fas fa-phone',
        ]) ?>
    </div>
</div>
<?php
$identiteHtml = (string) ob_get_clean();
?>
<div class="container is-max-desktop py-4">
    <?php require __DIR__ . '/../../flash.php' ?>

    <div class="card shadow-sm" style="border-radius: 12px; border: 1px solid #e5e7eb; overflow: hidden;">
        <div class="card-content p-6">
            <?php if (!empty($erreurs['global'])): ?>
                <?= Ui::notification(Ui::e((string) $erreurs['global']), 'is-danger', 'fas fa-exclamation-circle') ?>
            <?php endif; ?>

            <form action="<?= UrlService::generateUrl('hub', 'utilisateur/profil/modifier') ?>" method="POST">
                <input type="hidden" name="id" value="<?= Ui::e($user->id) ?>">

                <div class="is-flex is-justify-content-space-between is-align-items-flex-start is-flex-wrap-wrap mb-5" style="gap: 1.5rem;">
                    <div class="is-flex" style="gap: 1.25rem; align-items: flex-start;">
                        <div style="flex-shrink: 0; position: relative; display: inline-block;">
                            <?= Ui::avatar($user->getPhotoprofil(), $user->getInitiales(), 88) ?>
                        </div>

                        <div>
                            <h1 class="title is-4 mb-1" style="color: #111827; font-weight: 700;">
                                <?= Ui::e(($user->getPrenom() ?? '') . ' ' . ($user->getNom() ?? '')) ?>
                                <span class="has-text-grey" style="font-weight: 200; font-size: 0.8rem;">
                                    #<?= Ui::e($user->id) ?>
                                </span>
                            </h1>

                            <div class="tags are-small mb-3">
                                <?= Ui::tag('Modification', icon: 'fas fa-user-edit') ?>
                                <?php if ($user->getRole() !== null): ?>
                                    <?= Ui::tag($user->getRole()->name, color: 'is-link', icon: 'fas fa-id-badge') ?>
                                <?php endif; ?>
                            </div>

                            <div style="font-size: 0.875rem;">
                                <?= Ui::contactLine('fas fa-envelope', 'Email', $user->getEmail()) ?>
                                <?= Ui::contactLine('fas fa-phone', 'Téléphone', $user->getNumeroTelephone() ?? 'Non renseigné') ?>
                            </div>
                        </div>
                    </div>

                    <div class="is-flex is-flex-direction-column is-justify-content-flex-end" style="margin-top: auto;">
                        <div class="buttons are-small is-flex is-flex-direction-row-reverse" style="gap: 6px; margin-bottom: 0;">
                            <button id="btnSubmit" class="button is-primary has-text-weight-semibold" type="submit">
                                <span class="icon is-small"><i class="fas fa-check"></i></span>
                                <span>Enregistrer</span>
                            </button>
                            <a href="<?= UrlService::generateUrl($returnTarget->controller, $returnTarget->action, $returnTarget->params) ?>" class="button is-light">
                                Annuler
                            </a>
                        </div>
                    </div>
                </div>

                <hr class="my-5" style="background-color: #f3f4f6; height: 1px; border: none;">

                <?= Ui::box('Informations générales', 'fas fa-id-card', 'has-text-info', $identiteHtml) ?>

                <?php if (isset($extra)): ?>
                    <?= $extra($form) ?>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>