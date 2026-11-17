<?php

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Services\UrlService;

/**
 * @var Utilisateur $profil
 * @var string $titre
 */

$champsTexte = [];
$disponibilites = [];

if (method_exists($profil, 'getDetails')) {
    foreach ($profil->getDetails() as $libelle => $valeur) {
        if (is_bool($valeur)) {
            $disponibilites[$libelle] = $valeur;
        } else {
            $champsTexte[$libelle] = $valeur;
        }
    }
}


$estSuspendu = $profil->hasEtat(\WebApp\Modele\DataObject\enum\EtatUtilisateur::SUSPENDU)
?>

<div class="columns is-centered">
    <div class="column is-10-desktop">

        <div class="box mb-5">
            <div class="media is-align-items-center">
                <div class="media-left">
                    <figure class="image is-64x64">
                        <?php
                        $photo = $profil->getPhotoprofil();
                        $initiales = $profil->getInitiales();
                        $aUnePhoto = !empty($photo) && $photo !== $initiales;
                        ?>

                        <?php if ($aUnePhoto): ?>
                            <img class="is-rounded"
                                 src="<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="Photo de profil"
                                 style="width: 64px; height: 64px; object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <span class="has-background-primary has-text-white is-flex is-justify-content-center is-align-items-center"
                                  style="width: 64px; height: 64px; border-radius: 50%; font-size: 1.5rem; font-weight: bold;">
                                <?= htmlspecialchars($initiales, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endif; ?>
                    </figure>
                </div>
                <div class="media-content">
                    <h1 class="title is-4 mb-1">
                        <?= htmlspecialchars(($profil->getPrenom() ?? '') . ' ' . ($profil->getNom() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                    <div class="tags are-normal mb-1">
                        <?php if (method_exists($profil, 'getRole') && $profil->getRole()): ?>
                            <span class="tag is-info is-light">
                                <span class="icon is-small mr-1"><i class="fas fa-id-badge"></i></span>
                                <?= htmlspecialchars($profil->getRole()->name, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endif; ?>
                        <?php if (method_exists($profil, 'getEtat') && $profil->getEtat()): ?>
                            <span class="tag is-success is-light">
                                <?= htmlspecialchars($profil->getEtat()->value, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="is-size-7 has-text-grey">
                        <span class="icon is-small mr-1"><i class="fas fa-envelope"></i></span>
                        <?= htmlspecialchars($profil->getEmail() ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?>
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
                    <p class="heading has-text-grey">Identifiant interne</p>
                    <p class="is-size-6 has-text-weight-semibold">#<?= htmlspecialchars((string)$profil->id, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="column is-half">
                    <p class="heading has-text-grey">Numéro de téléphone</p>
                    <p class="is-size-6">
                        <?= (method_exists($profil, 'getNumeroTelephone') && $profil->getNumeroTelephone())
                                ? htmlspecialchars($profil->getNumeroTelephone(), ENT_QUOTES, 'UTF-8')
                                : '<span class="has-text-grey-light">Non renseigné</span>' ?>
                    </p>
                </div>
            </div>
        </div>

        <?php if (!empty($champsTexte)): ?>
            <div class="box mb-5">
                <h2 class="title is-5 mb-4">
                    <span class="icon mr-2 has-text-info"><i class="fas fa-briefcase"></i></span>
                    Détails du parcours
                </h2>
                <div class="columns is-multiline">
                    <?php foreach ($champsTexte as $libelle => $valeur): ?>
                        <div class="column is-half">
                            <p class="heading has-text-grey"><?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?></p>

                            <?php if (!empty($valeur) && filter_var($valeur, FILTER_VALIDATE_URL)): ?>
                                <p class="is-size-6">
                                    <a href="<?= htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="button is-small is-link is-light">
                                        <span class="icon"><i class="fas fa-link"></i></span>
                                        <span>Consulter le lien</span>
                                    </a>
                                </p>
                            <?php else: ?>
                                <p class="is-size-6">
                                    <?= !empty($valeur)
                                            ? htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8')
                                            : '<span class="has-text-grey-light">Non renseigné</span>' ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($disponibilites)): ?>
            <div class="box mb-5">
                <h2 class="title is-5 mb-4">
                    <span class="icon mr-2 has-text-warning"><i class="fas fa-handshake"></i></span>
                    Disponibilités
                </h2>
                <div class="columns is-multiline">
                    <?php foreach ($disponibilites as $libelle => $actif): ?>
                        <div class="column is-half">
                            <div class="is-flex is-align-items-center">
                                <?php if ($actif): ?>
                                    <span class="tag is-success is-light mr-2">
                                        <i class="fas fa-check"></i>
                                    </span>
                                    <span class="has-text-weight-medium"><?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?></span>
                                <?php else: ?>
                                    <span class="tag is-light has-text-grey mr-2">
                                        <i class="fas fa-times"></i>
                                    </span>
                                    <span class="has-text-grey"><?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="is-flex is-justify-content-space-between is-align-items-center mt-5">
            <a href="<?= UrlService::generateUrl("admin", "utilisateurs") ?>" class="button is-light">
                Retour à la liste
            </a>

            <!-- Bouton dynamique selon l'état -->
            <?php if ($estSuspendu): ?>
                <button class="button is-success is-light" onclick="modalSuspension.showModal()">
                    <span class="icon"><i class="fas fa-user-check"></i></span>
                    <span>Réactiver le profil</span>
                </button>
            <?php else: ?>
                <button class="button is-danger is-light" onclick="modalSuspension.showModal()">
                    <span class="icon"><i class="fas fa-user-slash"></i></span>
                    <span>Suspendre le profil</span>
                </button>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- Modale dynamique selon l'état -->
<dialog id="modalSuspension">
    <div class="mb-4 has-text-weight-semibold">
        <?= $estSuspendu ? "Êtes-vous sûr de vouloir réactiver ce profil ?" : "Êtes-vous sûr de vouloir suspendre ce profil ?" ?>
    </div>
    <div class="buttons is-right">
        <?php if ($estSuspendu): ?>
            <a href="<?= UrlService::generateUrl("administrateur", "utilisateur/reactiver", ["id" => $profil->id]) ?>" class="button is-success">
                Oui, réactiver
            </a>
        <?php else: ?>
            <a href="<?= UrlService::generateUrl("administrateur", "utilisateur/suspendre", ["id" => $profil->id]) ?>" class="button is-danger">
                Oui, suspendre
            </a>
        <?php endif; ?>
        <button class="button is-link is-light" onclick="modalSuspension.close()">
            Annuler
        </button>
    </div>
</dialog>

<style>
    dialog {
        border: none;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 0 20px rgba(0,0,0,0.15);
    }
</style>