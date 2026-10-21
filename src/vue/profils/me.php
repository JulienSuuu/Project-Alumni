<?php
use WebApp\Modele\DataObject\Alumni;
use WebApp\Modele\DataObject\Utilisateur;
use WebApp\Services\UrlService;

/**
 * @var Utilisateur $profil
 * @var string $titre
 */
?>

<div class="columns is-centered">
    <div class="column is-10-desktop">
        <div class="box mb-5">
            <div class="media is-align-items-center">
                <div class="media-left">
                    <figure class="image is-64x64">
                        <span class="has-background-primary has-text-white is-flex is-justify-content-center is-align-items-center"
                                style="width: 64px; height: 64px; border-radius: 50%; font-size: 1.5rem; font-weight: bold;">
                            <?= htmlspecialchars($profil->getPhotoprofil(), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </figure>
                </div>
                <div class="media-content">
                    <h1 class="title is-4 mb-1">
                        <?= htmlspecialchars($profil->getPrenom() . ' ' . $profil->getNom(), ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                    <div class="tags are-normal mb-1">
                        <span class="tag is-info is-light">
                            <span class="icon is-small mr-1"><i class="fas fa-id-badge"></i></span>
                            <?= htmlspecialchars($profil->getRole()->name, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="tag is-success is-light">
                            <?= htmlspecialchars($profil->getEtat()->value, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    <p class="is-size-7 has-text-grey">
                        <span class="icon is-small mr-1"><i class="fas fa-envelope"></i></span>
                        <?= htmlspecialchars($profil->getEmail(), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="box mb-5">
            <h2 class="title is-5 mb-4">
                <span class="icon mr-2 has-text-primary"><i class="fas fa-user-circle"></i></span>
                Informations du compte
            </h2>
            <div class="columns is-multiline">
                <div class="column is-half">
                    <p class="heading has-text-grey">Identifiant</p>
                    <p class="is-size-6 has-text-weight-semibold">#<?= htmlspecialchars((string)$profil->id, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="column is-half">
                    <p class="heading has-text-grey">Email universitaire</p>
                    <p class="is-size-6"><?= htmlspecialchars($profil->getEmail(), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="column is-half">
                    <p class="heading has-text-grey">Nom</p>
                    <p class="is-size-6"><?= htmlspecialchars($profil->getNom(), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="column is-half">
                    <p class="heading has-text-grey">Prénom</p>
                    <p class="is-size-6"><?= htmlspecialchars($profil->getPrenom(), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        </div>

        <?php if ($profil instanceof Alumni): ?>
            <div class="box mb-5">
                <h2 class="title is-5 mb-4">
                    <span class="icon mr-2 has-text-info"><i class="fas fa-graduation-cap"></i></span>
                    Parcours Alumni
                </h2>
                <div class="columns is-multiline">
                    <div class="column is-half">
                        <p class="heading has-text-grey">Numéro étudiant</p>
                        <p class="is-size-6"><?= $profil->getNumEtudiant() ?: 'Non renseigné' ?></p>
                    </div>
                    <div class="column is-half">
                        <p class="heading has-text-grey">Statut actuel</p>
                        <p class="is-size-6"><?= htmlspecialchars($profil->getStatutActuel() ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div class="column is-half">
                        <p class="heading has-text-grey">LinkedIn</p>
                        <p class="is-size-6">
                            <?php if ($profil->getLienLinkedin()): ?>
                                <a href="<?= htmlspecialchars($profil->getLienLinkedin(), ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="button is-small is-link is-light">
                                    <span class="icon"><i class="fab fa-linkedin"></i></span>
                                    <span>Voir le profil</span>
                                </a>
                            <?php else: ?>
                                <span class="has-text-grey-light">Non renseigné</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="column is-half">
                        <p class="heading has-text-grey">Email secondaire</p>
                        <p class="is-size-6"><?= htmlspecialchars($profil->getEmailSecondaire() ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>

                <hr>

                <h3 class="title is-6 mb-3">Disponibilités pour les étudiants :</h3>
                <div class="tags are-medium">
                    <?php if ($profil->isDispoMentorat()): ?>
                        <span class="tag is-success is-light"><i class="fas fa-check mr-1"></i> Mentorat</span>
                    <?php endif; ?>
                    <?php if ($profil->isDispoTemoignage()): ?>
                        <span class="tag is-success is-light"><i class="fas fa-check mr-1"></i> Témoignage</span>
                    <?php endif; ?>
                    <?php if ($profil->isDispoJury()): ?>
                        <span class="tag is-success is-light"><i class="fas fa-check mr-1"></i> Participation à des jurys</span>
                    <?php endif; ?>
                    <?php if ($profil->isDispoRecrutement()): ?>
                        <span class="tag is-success is-light"><i class="fas fa-check mr-1"></i> Recrutement de stagiaires</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="field is-grouped is-grouped-right mt-5">
            <p class="control">
                <a href="<?= UrlService::generateUrl("hub", "index") ?>" class="button is-light">
                    Retour au Hub
                </a>
            </p>
            <p class="control">
                <a href="<?= UrlService::generateUrl("hub", "me/modifier") ?>" class="button is-primary">
                    Modifier mon profil
                </a>
            </p>
        </div>

    </div>
</div>