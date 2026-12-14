<?php

/**
 * @var bool $afficherModalPremiereConnexion
 * @var bool $aRempliRgpd
 * @var bool $motDePasseChange
 * @var string $titre
 */

use WebApp\Modele\DataObject\enum\Role;
use WebApp\Services\UrlService;

$sessionUser = $_SESSION['utilisateur'] ?? null;
$idUser = (string)($sessionUser['id'] ?? '');
$emailUser = (string)($sessionUser['mail'] ?? '');
$role = $sessionUser['role'] ?? null;
$roleValue = $role instanceof Role ? $role->value : $role;

$estAdmin = ($roleValue === Role::AdminSystem->value);
$estDepartement = ($roleValue === Role::Departement->value);
$estPrea = ($roleValue === Role::PREA->value);
$estAlumni = ($roleValue === Role::Alumni->value);

$estGestionnaire = $estAdmin || $estDepartement || $estPrea;

$labelEspace = match ($roleValue) {
    Role::AdminSystem->value => 'ESPACE ADMINISTRATION',
    Role::Departement->value => 'ESPACE DÉPARTEMENT',
    Role::PREA->value        => 'ESPACE PRÉA',
    default                  => 'ESPACE ALUMNI',
};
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

<div class="container is-max-desktop my-4">
    <div class="is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap mb-5" style="gap: 12px;">
        <div>
            <span class="tag is-info is-light has-text-weight-bold mb-2"><?= htmlspecialchars($labelEspace, ENT_QUOTES, 'UTF-8') ?></span>
            <h1 class="title is-3 mb-1">Tableau de bord</h1>
            <p class="is-size-6 has-text-grey">
                Bienvenue sur le portail Alumni de l'IUT de Montpellier-Sète.
            </p>
        </div>

        <?php if ($emailUser !== ''): ?>
            <div class="surface-card py-2 px-4 is-flex is-align-items-center" style="gap: 10px;">
                <span class="icon has-text-primary"><i class="fas fa-user-circle fa-lg"></i></span>
                <div>
                    <p class="is-size-7 has-text-grey mb-0">Connecté en tant que</p>
                    <p class="is-size-7 has-text-weight-bold" style="color: #202733;"><?= htmlspecialchars($emailUser, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="columns is-multiline">
        <!-- Carte Mon Profil -->
        <div class="column is-one-third">
            <div class="surface-card p-5 is-flex is-flex-direction-column is-justify-content-space-between" style="height: 100%;">
                <div>
                    <div class="is-flex is-align-items-center mb-3" style="gap: 12px;">
                        <span class="icon is-medium has-text-primary" style="background: #EBF5FF; border-radius: 8px; padding: 20px;">
                            <i class="fas fa-id-badge fa-lg"></i>
                        </span>
                        <div>
                            <h2 class="title is-5 mb-0">Mon Profil</h2>
                            <p class="is-size-7 has-text-grey">Informations personnelles</p>
                        </div>
                    </div>
                    <p class="is-size-7 has-text-grey mb-4">
                        Consultez et mettez à jour les informations de votre compte, votre photo et vos disponibilités.
                    </p>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= UrlService::generateUrl("hub", "me") ?>" class="button is-small btn-primary-custom">
                        Voir mon profil
                    </a>
                    <?php if ($idUser !== ''): ?>
                        <a href="<?= UrlService::generateUrl("hub", "utilisateur/profil/modifier", ['id' => $idUser]) ?>" class="button is-small is-light">
                            Modifier
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Carte Offres & Stages -->
        <div class="column is-one-third">
            <div class="surface-card p-5 is-flex is-flex-direction-column is-justify-content-space-between" style="height: 100%;">
                <div>
                    <div class="is-flex is-align-items-center mb-3" style="gap: 12px;">
                        <span class="icon is-medium has-text-info" style="background: #E1EFFE; border-radius: 8px; padding: 20px;">
                            <i class="fas fa-briefcase fa-lg"></i>
                        </span>
                        <div>
                            <h2 class="title is-5 mb-0">Offres & Stages</h2>
                            <p class="is-size-7 has-text-grey">Stages, alternance, emploi</p>
                        </div>
                    </div>
                    <p class="is-size-7 has-text-grey mb-4">
                        <?= $estAlumni
                                ? "Gérez les offres que vous avez déposées ou publiez une nouvelle opportunité pour les étudiants."
                                : "Consultez le catalogue des offres de stages, d'alternance et d'emploi déposées par les alumnis." ?>
                    </p>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= UrlService::generateUrl("hub", "offres") ?>" class="button is-small btn-primary-custom">
                        Voir les offres
                    </a>
                    <?php if ($estAlumni): ?>
                        <a href="<?= UrlService::generateUrl("hub", "offres/formulaire") ?>" class="button is-small is-light">
                            + Créer une offre
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Carte Événements -->
        <div class="column is-one-third">
            <div class="surface-card p-5 is-flex is-flex-direction-column is-justify-content-space-between" style="height: 100%;">
                <div>
                    <div class="is-flex is-align-items-center mb-3" style="gap: 12px;">
                        <span class="icon is-medium has-text-warning" style="background: #FEF3C7; border-radius: 8px; padding: 20px;">
                            <i class="fas fa-calendar-alt fa-lg"></i>
                        </span>
                        <div>
                            <h2 class="title is-5 mb-0">Événements</h2>
                            <p class="is-size-7 has-text-grey">Vie du réseau & rencontres</p>
                        </div>
                    </div>
                    <p class="is-size-7 has-text-grey mb-4">
                        Retrouvez les tables rondes, conférences, interventions et forums organisés par l'IUT et le PREA.
                    </p>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= UrlService::generateUrl("hub", "evenements") ?>" class="button is-small btn-primary-custom">
                        Voir les événements
                    </a>
                    <?php if ($estDepartement || $estPrea): ?>
                        <a href="<?= UrlService::generateUrl("hub", "evenements/formulaire") ?>" class="button is-small is-light">
                            + Nouvel événement
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($estGestionnaire): ?>
            <!-- Carte Révision des candidatures (Admin / PREA / Département) -->
            <div class="column is-half">
                <div class="surface-card p-5 is-flex is-flex-direction-column is-justify-content-space-between" style="height: 100%;">
                    <div>
                        <div class="is-flex is-align-items-center mb-3" style="gap: 12px;">
                            <span class="icon is-medium has-text-success" style="background: #DEF7EC; border-radius: 8px; padding: 20px;">
                                <i class="fas fa-folder-open fa-lg"></i>
                            </span>
                            <div>
                                <h2 class="title is-5 mb-0">Demandes de candidature</h2>
                                <p class="is-size-7 has-text-grey">Validation & gestion des doublons</p>
                            </div>
                        </div>
                        <p class="is-size-7 has-text-grey mb-4">
                            Examinez les candidatures spontanées en attente, validez les inscriptions et traitez les doublons détectés.
                        </p>
                    </div>
                    <div class="buttons mb-0">
                        <a href="<?= UrlService::generateUrl("revision", "candidatures") ?>" class="button is-small btn-primary-custom">
                            Réviser les candidatures
                        </a>
                    </div>
                </div>
            </div>

            <!-- Carte Annuaire (Admin / PREA / Département) -->
            <div class="column is-half">
                <div class="surface-card p-5 is-flex is-flex-direction-column is-justify-content-space-between" style="height: 100%;">
                    <div>
                        <div class="is-flex is-align-items-center mb-3" style="gap: 12px;">
                            <span class="icon is-medium has-text-primary" style="background: #EBF5FF; border-radius: 8px; padding: 20px;">
                                <i class="fas fa-users fa-lg"></i>
                            </span>
                            <div>
                                <h2 class="title is-5 mb-0">
                                    <?= $estDepartement ? 'Annuaire des alumnis' : 'Annuaire des utilisateurs' ?>
                                </h2>
                                <p class="is-size-7 has-text-grey">Référentiel des comptes</p>
                            </div>
                        </div>
                        <p class="is-size-7 has-text-grey mb-4">
                            Recherchez et filtrez les comptes enregistrés sur la plateforme pour consulter ou gérer leurs profils.
                        </p>
                    </div>
                    <div class="buttons mb-0">
                        <a href="<?= UrlService::generateUrl("hub", "utilisateurs") ?>" class="button is-small btn-primary-custom">
                            Ouvrir l'annuaire
                        </a>
                        <?php if ($estAdmin): ?>
                            <a href="<?= UrlService::generateUrl("admin", "utilisateurs/creation") ?>" class="button is-small is-light">
                                + Nouvel utilisateur
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
