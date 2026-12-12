<?php

/**
 * @var bool $afficherModalPremiereConnexion
 * @var bool $aRempliRgpd
 * @var bool $motDePasseChange
 * @var string $titre
 */

use WebApp\Services\UrlService;

?>

<div class="modal <?= (!empty($afficherModalPremiereConnexion)) ? 'is-active' : '' ?>">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">
                <?= (!$motDePasseChange) ? 'Sécurité : Nouveau mot de passe' : 'Configuration initiale : Consentements RGPD' ?>
            </p>
        </header>
        <section class="modal-card-body">
            <?php if (!$motDePasseChange): ?>
                <div class="box">
                    <h2 class="title is-5">Veuillez définir votre mot de passe définitif</h2>
                    <p class="subtitle is-6 has-text-grey mb-4">
                        Pour des raisons de sécurité, vous devez modifier votre mot de passe temporaire avant d'accéder au portail.
                    </p>
                    <?php require __DIR__ . "/connexion/changementMDP.php"; ?>
                </div>
            <?php elseif (!$aRempliRgpd): ?>
                <?php require __DIR__ . "/connexion/formulaireDroitsRGPD.php"; ?>
            <?php endif; ?>
        </section>
    </div>
</div>

<div class="block">
    <h1 class="title is-3 mb-2">Tableau de bord</h1>
    <p class="subtitle is-6 has-text-grey">Bienvenue sur le portail Alumni de l'IUT de Montpellier-Sète.</p>
</div>

<div class="columns is-multiline">
    <div class="column is-one-third">
        <div class="card">
            <div class="card-content">
                <div class="media">
                    <div class="media-left">
                        <span class="icon is-large has-text-primary"><i class="fas fa-id-badge fa-2x"></i></span>
                    </div>
                    <div class="media-content">
                        <p class="title is-5">Mon Profil</p>
                        <p class="subtitle is-6 has-text-grey">Consulter vos informations</p>
                    </div>
                </div>
                <div class="content">
                    Accédez aux détails de votre compte et à vos disponibilités.
                </div>
            </div>
            <footer class="card-footer">
                <a href="<?= UrlService::generateUrl("hub", "me") ?>" class="card-footer-item">Voir mon profil</a>
            </footer>
        </div>
    </div>

    <div class="column is-one-third">
        <div class="card">
            <div class="card-content">
                <div class="media">
                    <div class="media-left">
                        <span class="icon is-large has-text-info"><i class="fas fa-briefcase fa-2x"></i></span>
                    </div>
                    <div class="media-content">
                        <p class="title is-5">Offres & Stages</p>
                        <p class="subtitle is-6 has-text-grey">Consulter et déposer des offres</p>
                    </div>
                </div>
                <div class="content">
                    Consultation et publication d'offres de stages, d'alternance et d'emploi.
                </div>
            </div>
            <footer class="card-footer">
                <a href="<?= UrlService::generateUrl("hub", "offres") ?>" class="card-footer-item">Voir les offres</a>
            </footer>
        </div>
    </div>

    <div class="column is-one-third">
        <div class="card">
            <div class="card-content">
                <div class="media">
                    <div class="media-left">
                        <span class="icon is-large has-text-warning"><i class="fas fa-calendar-alt fa-2x"></i></span>
                    </div>
                    <div class="media-content">
                        <p class="title is-5">Événements</p>
                        <p class="subtitle is-6 has-text-grey">Consulter les publications</p>
                    </div>
                </div>
                <div class="content">
                    Rencontres, jurys, tables rondes et conférences de l'IUT.
                </div>
            </div>
            <footer class="card-footer">
                <a href="<?= UrlService::generateUrl("hub", "evenements") ?>" class="card-footer-item">Voir les événements</a>
            </footer>
        </div>
    </div>
</div>