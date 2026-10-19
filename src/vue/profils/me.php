<?php
/**
 * @var Utilisateur $profil
 */

use WebApp\Modele\DataObject\Utilisateur;

?>

<div class="container">
    <div class="columns">
        <div class="column">

            <div class="box">
                <div class="media">
                    <div class="media-left">
                        <figure class="image is-64x64">
                <span class="is-rounded has-background-primary has-text-white is-flex.is-justify-content-center.is-align-items-center" style="width: 64px; height: 64px; font-size: 1.5rem; font-weight: bold; display: flex; align-items: center; justify-content: center;">
                    <?= strtoupper($profil->getPhotoprofil()) ?>
                </span>
                        </figure>
                    </div>

                    <div class="media-content">
                        <p class="title is-4 mb-1">
                            <?= htmlspecialchars($profil->getPrenom()) ?> <?= htmlspecialchars($profil->getNom()) ?>
                        </p>
                        <p class="subtitle is-6 text-muted mb-2">
                            <span class="tag is-info is-light"><?= htmlspecialchars($profil->getRole()->name) ?></span>
                        </p>
                        <p class="is-size-7 has-text-grey">
                            <span class="icon is-small"><i class="fas fa-envelope"></i></span>
                            <?= htmlspecialchars($profil->getEmail()) ?>
                        </p>
                    </div>
                </div>

                <hr>

                <h3 class="title is-5 mb-3">
                <span class="icon-text">
                <span class="icon"><i class="fas fa-user-circle"></i></span>
                <span>Informations du compte</span>
                </span>
                </h3>

                <div class="content">
                    <ul>
                        <li><strong>Identifiant :</strong> #<?= htmlspecialchars($profil->id) ?></li>
                        <li><strong>Email :</strong> <?= htmlspecialchars($profil->getEmail()) ?></li>
                        <li><strong>Nom :</strong> <?= htmlspecialchars($profil->getNom()) ?></li>
                        <li><strong>Prénom :</strong> <?= htmlspecialchars($profil->getPrenom()) ?></li>
                        <li><strong>Date de naissance :</strong> <?= htmlspecialchars($profil->getDateNaissance()->format("Y-m-d")) ?></li>
                    </ul>
                </div>

                <?php $detailsSpecifiques = $profil->getDetails(); ?>

                <?php if (!empty($detailsSpecifiques)): ?>
                    <hr>
                    <h3 class="title is-5 mb-3">
                        <span class="icon-text">
                            <span class="icon"><i class="fas fa-briefcase"></i></span>
                            <span>Détails du profil</span>
                        </span>
                    </h3>

                    <div class="content">
                        <ul>
                            <?php foreach ($detailsSpecifiques as $libelle => $valeur): ?>
                                <li><strong><?= htmlspecialchars($libelle) ?> :</strong> <?= htmlspecialchars($valeur ?? 'Non renseigné') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <hr>

                <div class="field is-grouped is-grouped-right mt-5">
                    <p class="control">
                        <a href="<?= \WebApp\Services\UrlService::generateUrl("hub", "index") ?>" class="button is-light">
                            <span class="icon"><i class="fas fa-arrow-left"></i></span>
                            <span>Retour au Hub</span>
                        </a>
                    </p>
                    <p class="control">
                        <a href="<?= \WebApp\Services\UrlService::generateUrl("hub", "me/modifier") ?>" class="button is-primary">
                            <span class="icon"><i class="fas fa-edit"></i></span>
                            <span>Modifier mon profil</span>
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
