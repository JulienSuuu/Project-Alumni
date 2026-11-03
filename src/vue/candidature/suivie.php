<?php

use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Services\UrlService;

/**
 * @var CandidatureDTO $candidature
 * @var string $titre
 */

$etat = $candidature->getEtat();

$configEtat = match ($etat) {
    EtatCandidature::ATTENTE => [
        'classe' => 'is-warning',
        'icone' => 'fa-clock',
        'titre' => 'En cours d\'examen',
        'message' => 'Votre demande a bien été transmise au département. Une vérification manuelle auprès des registres est en cours.'
    ],
    EtatCandidature::ACCEPTE => [
        'classe' => 'is-success',
        'icone' => 'fa-check-circle',
        'titre' => 'Candidature validée',
        'message' => 'Félicitations ! Votre candidature a été acceptée. Un email contenant vos instructions d\'activation et votre mot de passe temporaire vous a été envoyé.'
    ],
    EtatCandidature::REFUSE => [
        'classe' => 'is-danger',
        'icone' => 'fa-times-circle',
        'titre' => 'Candidature refusée',
        'message' => 'Après vérification des archives du département, votre candidature n\'a pas pu être validée.'
    ],
    EtatCandidature::Doublon => [
        'classe' => 'is-info',
        'icone' => 'fa-info-circle',
        'titre' => 'Vérification complémentaire',
        'message' => 'Une fiche similaire a été détectée dans le référentiel. Votre dossier fait l\'objet d\'une revue manuelle par le département.'
    ]
};
?>

<div class="columns is-centered mt-5">
    <div class="column is-three-quarters-tablet is-two-thirds-desktop">
        <h1 class="title has-text-centered mb-5"><?= htmlspecialchars($titre ?? 'Suivi de candidature', ENT_QUOTES, 'UTF-8') ?></h1>

        <div class="notification <?= $configEtat['classe'] ?> is-light mb-5">
            <div class="media">
                <div class="media-left">
                    <span class="icon is-large">
                        <i class="fas <?= $configEtat['icone'] ?> fa-2x"></i>
                    </span>
                </div>
                <div class="media-content">
                    <p class="title is-5 mb-1"><?= $configEtat['titre'] ?></p>
                    <p class="subtitle is-6"><?= $configEtat['message'] ?></p>
                </div>
            </div>
        </div>

        <div class="box">
            <h2 class="title is-5 mb-4">
                <span class="icon-text">
                    <span class="icon"><i class="fas fa-file-alt"></i></span>
                    <span>Récapitulatif de votre demande</span>
                </span>
            </h2>

            <div class="columns is-multiline">
                <div class="column is-half">
                    <p class="heading has-text-grey">Candidat</p>
                    <p class="is-size-6 has-text-weight-semibold">
                        <?= htmlspecialchars($candidature->prenomCandidat . ' ' . $candidature->nomCandidat, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <div class="column is-half">
                    <p class="heading has-text-grey">Adresse email</p>
                    <p class="is-size-6">
                        <?= htmlspecialchars($candidature->email, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <div class="column is-half">
                    <p class="heading has-text-grey">Date de dépôt</p>
                    <p class="is-size-6">
                        <?= htmlspecialchars($candidature->formatDateDepot('d/m/Y'), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <div class="column is-half">
                    <p class="heading has-text-grey">Numéro étudiant</p>
                    <p class="is-size-6">
                        <?= !empty($candidature->numEtudiant) ? htmlspecialchars((string)$candidature->numEtudiant, ENT_QUOTES, 'UTF-8') : '<span class="has-text-grey-light">Non renseigné</span>' ?>
                    </p>
                </div>

                <div class="column is-half">
                    <p class="heading has-text-grey">Diplôme visé</p>
                    <p class="is-size-6">
                        <?= htmlspecialchars(strtoupper($candidature->diplome), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <div class="column is-half">
                    <p class="heading has-text-grey">Année d'obtention</p>
                    <p class="is-size-6">
                        <?= htmlspecialchars($candidature->anneeObtention->format('Y'), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <?php if (!empty($candidature->nomparcours)): ?>
                    <div class="column is-full">
                        <p class="heading has-text-grey">Parcours / Option</p>
                        <p class="is-size-6">
                            <?= htmlspecialchars($candidature->nomparcours, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <hr>

            <div class="field is-grouped is-grouped-centered">
                <p class="control">
                    <a href="<?= UrlService::generateUrl("authentification", "connexion") ?>" class="button is-link is-light">
                        <span class="icon"><i class="fas fa-arrow-left"></i></span>
                        <span>Retour à l'accueil</span>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>