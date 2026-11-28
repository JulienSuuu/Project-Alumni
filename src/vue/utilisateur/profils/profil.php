<?php

use WebApp\HTML\UiHelper as Ui;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\base\AdminDepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\AlumniAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Services\UrlService;

/**
 * @var View $view
 * @var Utilisateur $profil
 * @var string $actions
 */
?>

<div class="container is-max-desktop py-4">
    <div class="card shadow-sm" style="border-radius: 12px; border: 1px solid #e5e7eb; overflow: hidden;">
        <div class="card-content p-6">

            <div class="is-flex is-justify-content-space-between is-align-items-flex-start is-flex-wrap-wrap mb-5" style="gap: 1.5rem;">

                <div class="is-flex" style="gap: 1.25rem; align-items: flex-start;">
                    <div style="flex-shrink: 0; position: relative; display: inline-block;">
                        <?= Ui::avatar($profil->getPhotoprofil(), $profil->getInitiales(), 88) ?>
                        <?= Ui::avatarUploadForm(
                                UrlService::generateUrl('hub', 'utilisateur/profil/photo'),
                                $profil->id,
                                inputId: 'photoProfil_' . $profil->id
                        ) ?>
                    </div>

                    <div>
                        <h1 class="title is-4 mb-1" style="color: #111827; font-weight: 700;">
                            <?= Ui::e($profil->getPrenom() . ' ' . $profil->getNom()) ?>
                            <span class="has-text-grey" style="font-weight: 200; font-size: 0.8rem;">
                            #<?= htmlspecialchars((string)$profil->id, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </h1>

                        <div class="tags are-small mb-3">
                            <?=$view->render("composants/role_badge.php", ["roleName" => $profil->getRole()->name, "lowerCase" => true, "icon" => "fas fa-id-badge"]) ?>
                            <?=$view->render("composants/etat_utilisateur_badge.php", ["etat" => $profil->getEtat(), "lowerCase" => true]) ?>
                        </div>

                        <div style="font-size: 0.875rem;">
                            <?= Ui::contactLine('fas fa-envelope', 'Email', $profil->getEmail()) ?>
                            <?= Ui::contactLine('fas fa-phone', 'Téléphone', $profil->getNumeroTelephone() ?? "Non renseigné") ?>
                        </div>
                    </div>
                </div>

                <div class="is-flex is-flex-direction-column is-justify-content-flex-end" style="margin-top: auto;">
                    <div class="buttons are-small is-flex is-flex-direction-row-reverse" style="gap: 6px; margin-bottom: 0;">
                        <?= $actions ?>
                    </div>
                </div>

            </div>

            <hr class="my-5" style="background-color: #f3f4f6; height: 1px; border: none;">

            <?php if ($profil instanceof AlumniAwareInterface): ?>
                <?= $view->render('utilisateur/profils/partials/alumni.php', ['alumni' => $profil]) ?>
            <?php elseif ($profil instanceof AdminDepartementAwareInterface): ?>
                <?= $view->render('utilisateur/profils/partials/admin_departement.php', ['admin' => $profil]) ?>
            <?php endif; ?>

        </div>
    </div>

</div>