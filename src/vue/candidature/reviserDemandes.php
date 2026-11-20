<?php

use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Services\UrlService;

if (empty($candidatures)) {
    $candidatures = [];
}

$pageActuelle = $pageActuelle ?? max(1, (int)($_GET['page'] ?? 1));
$parPage = $parPage ?? (int)($_GET['parPage'] ?? 10);
$totalCandidatures = $totalCandidatures ?? count($candidatures);
$totalPages = $totalPages ?? max(1, (int)ceil($totalCandidatures / max(1, $parPage)));
$recherche = $recherche ?? trim($_GET['recherche'] ?? '');
$filtreStatut = $filtreStatut ?? ($_GET['statut'] ?? '');
$tri = $tri ?? ($_GET['tri'] ?? 'date');
$ordre = $ordre ?? ($_GET['ordre'] ?? 'DESC');

$genererLienTri = function (string $colonne) use ($parPage, $recherche, $filtreStatut, $tri, $ordre): string {
    $nouvelOrdre = ($tri === $colonne && $ordre === 'ASC') ? 'DESC' : 'ASC';
    return UrlService::generateUrl("revision", "candidatures", [
            'page' => 1,
            'parPage' => $parPage,
            'recherche' => $recherche,
            'statut' => $filtreStatut,
            'tri' => $colonne,
            'ordre' => $nouvelOrdre
    ]);
};

$iconeTri = function (string $colonne) use ($tri, $ordre): string {
    if ($tri !== $colonne) return '▲▼';
    return $ordre === 'ASC' ? '▲' : '▼';
};
?>

<style>
    body {
        background-color: #F3F4F6;
        color: #202733;
    }
    .container.is-max-desktop {
        max-width: 1200px;
    }
    .surface-card {
        background-color: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .btn-primary-custom {
        background-color: #3182CE;
        color: #FFFFFF;
        border: none;
    }
    .btn-primary-custom:hover {
        background-color: #2B6CB0;
        color: #FFFFFF;
    }
    .btn-accept-custom {
        background-color: #8CC63F;
        color: #FFFFFF;
        border: none;
    }
    .btn-accept-custom:hover {
        background-color: #7AB332;
        color: #FFFFFF;
    }
    .btn-danger-custom {
        background-color: #EF2D4D;
        color: #FFFFFF;
        border: none;
    }
    .btn-danger-custom:hover {
        background-color: #D91E3E;
        color: #FFFFFF;
    }
    .table-header-custom th {
        background-color: #F9FAFB;
        color: #536173;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 1px solid #E5E7EB;
        white-space: nowrap;
        vertical-align: middle;
        padding: 0.75rem 0.5rem;
    }
    .table tbody td {
        padding: 0.85rem 0.5rem;
    }
    .sort-arrows {
        font-size: 0.65rem;
        color: #536173;
        margin-left: 4px;
        vertical-align: middle;
    }
    .text-secondary-custom {
        color: #536173;
    }
    .nowrap-cell {
        white-space: nowrap;
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .nowrap-cell p,
    .nowrap-cell a {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: block;
    }
    .actions-cell {
        white-space: nowrap;
        width: 1%;
    }
    .actions-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .action-divider {
        color: #D1D5DB;
        margin: 0 2px;
        user-select: none;
    }
    dialog.dossier-modal {
        border: none;
        border-radius: 8px;
        padding: 0;
        max-width: 640px;
        width: 92%;
        margin: auto;
        white-space: normal;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
    }
    dialog.dossier-modal p {
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    dialog.dossier-modal::backdrop {
        background: rgba(32, 39, 51, 0.45);
    }
</style>

<div class="container is-max-desktop">
    <?php require __DIR__ . "/../flash.php"; ?>

    <?php
    $erreurModale = \WebApp\Lib\Session::getInstance()->popOrNull("erreur_modale_candidature");
    ?>
    <?php if (!empty($erreurModale)): ?>
        <dialog id="modalErreurCandidature" class="dossier-modal has-text-left">
            <div class="p-4 is-flex is-justify-content-space-between is-align-items-center" style="border-bottom: 1px solid #E5E7EB; background-color: #FDE8E8;">
                <h3 class="title is-5 mb-0" style="color: #9B1C1C;">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Action impossible — Email déjà utilisé
                </h3>
                <button type="button" class="delete" onclick="document.getElementById('modalErreurCandidature').close()"></button>
            </div>
            <div class="p-5">
                <p class="has-text-weight-medium" style="color: #202733; white-space: pre-line;">
                    <?= htmlspecialchars($erreurModale, ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p class="is-size-7 text-secondary-custom mt-3">
                    Aucune modification n'a été envoyée à la base de données. Vous pouvez refuser ce dossier en doublon ou fusionner son parcours depuis la fiche concernée.
                </p>
            </div>
            <div class="p-4 is-flex is-justify-content-flex-end" style="border-top: 1px solid #E5E7EB; background-color: #F9FAFB;">
                <button type="button" class="button is-small btn-danger-custom has-text-weight-semibold" onclick="document.getElementById('modalErreurCandidature').close()">
                    Compris
                </button>
            </div>
        </dialog>
        <script>
            (function () {
                const modal = document.getElementById('modalErreurCandidature');
                if (modal && typeof modal.showModal === 'function') {
                    modal.showModal();
                }
            })();
        </script>
    <?php endif; ?>

    <span class="tag is-info is-light has-text-weight-bold mb-2">ESPACE DÉPARTEMENT & ADMINISTRATION</span>
    <div class="is-flex is-justify-content-space-between is-align-items-center mb-5">
        <h1 class="title is-3 mb-0" style="color: #202733;">Gestion des demandes de candidature</h1>
        <a href="<?= UrlService::generateUrl("hub", "index") ?>" class="button is-white" style="border: 1px solid #D1D5DB; color: #202733;">
            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
            <span>Tableau de bord</span>
        </a>
    </div>

    <div class="surface-card p-4 mb-4">
        <form action="<?= UrlService::generateUrl("revision", "candidatures") ?>" method="GET">
            <?php if (!UrlService::canAccessWithUri()): ?>
                <input type="hidden" name="controlleur" value="revision">
                <input type="hidden" name="action" value="candidatures">
            <?php endif; ?>
            <input type="hidden" name="parPage" value="<?= htmlspecialchars((string)$parPage, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="tri" value="<?= htmlspecialchars($tri, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="ordre" value="<?= htmlspecialchars($ordre, ENT_QUOTES, 'UTF-8') ?>">

            <div class="columns is-variable is-2 is-vcentered">
                <div class="column is-7">
                    <div class="control has-icons-left">
                        <input class="input" type="text" name="recherche"
                               aria-label="Rechercher une candidature"
                               placeholder="Recherche rapide nom, prénom, email, n° étudiant..."
                               value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">
                        <span class="icon is-small is-left">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                </div>
                <div class="column is-3">
                    <div class="select is-fullwidth">
                        <select name="statut" aria-label="Filtrer par statut" onchange="this.form.submit()">                            <option value="">Tous les statuts</option>
                            <option value="<?= EtatCandidature::ATTENTE->value ?>" <?= $filtreStatut === EtatCandidature::ATTENTE->value ? 'selected' : '' ?>>
                                En attente
                            </option>
                            <option value="<?= EtatCandidature::Doublon->value ?>" <?= $filtreStatut === EtatCandidature::Doublon->value ? 'selected' : '' ?>>
                                Doublon détecté
                            </option>
                            <option value="<?= EtatCandidature::ACCEPTE->value ?>" <?= $filtreStatut === EtatCandidature::ACCEPTE->value ? 'selected' : '' ?>>
                                Validé
                            </option>
                            <option value="<?= EtatCandidature::REFUSE->value ?>" <?= $filtreStatut === EtatCandidature::REFUSE->value ? 'selected' : '' ?>>
                                Refusé
                            </option>
                        </select>
                    </div>
                </div>
                <div class="column is-2">
                    <button type="submit" class="button btn-primary-custom is-fullwidth has-text-weight-semibold">
                        Rechercher
                    </button>
                </div>
            </div>
        </form>
    </div>

    <form id="formActionsGroupees" action="<?= UrlService::generateUrl("candidature", "action-groupee") ?>" method="POST">
        <input type="hidden" name="action_type" id="inputActionType" value="">
        <div class="surface-card p-4 mb-4 is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap">
            <label class="checkbox is-flex is-align-items-center">
                <input type="checkbox" id="checkAll" class="mr-2" style="width: 16px; height: 16px;">
                <span class="has-text-weight-semibold mr-1">Tout cocher / décocher</span>
                <span class="text-secondary-custom is-size-7" id="compteurSelection">(0 sélectionnée(s))</span>
            </label>
            <div class="buttons mb-0">
                <button type="submit" class="button btn-accept-custom is-small has-text-weight-semibold"
                        onclick="document.getElementById('inputActionType').value='accepter';">
                    <span class="icon is-small"><i class="fas fa-check"></i></span>
                    <span>Valider la sélection</span>
                </button>
                <button type="submit" class="button btn-danger-custom is-small has-text-weight-semibold"
                        onclick="document.getElementById('inputActionType').value='refuser';">
                    <span class="icon is-small"><i class="fas fa-trash-alt"></i></span>
                    <span>Refuser la sélection</span>
                </button>
            </div>
        </div>
    </form>

    <div class="surface-card">
        <div class="p-4 is-flex is-justify-content-space-between is-align-items-center" style="border-bottom: 1px solid #E5E7EB;">
            <h2 class="title is-6 mb-0" style="color: #202733;">
                Candidatures enregistrées (<?= htmlspecialchars((string)$totalCandidatures, ENT_QUOTES, 'UTF-8') ?>)
            </h2>
            <span class="is-size-7 text-secondary-custom">
                Page <?= htmlspecialchars((string)$pageActuelle, ENT_QUOTES, 'UTF-8') ?> sur <?= htmlspecialchars((string)$totalPages, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <div class="table-container mb-0">
            <table class="table is-fullwidth is-hoverable mb-0">
                <thead class="table-header-custom">
                <tr>
                    <th style="width: 45px;"></th>
                    <th class="has-text-centered">
                        <a href="<?= htmlspecialchars($genererLienTri('candidat'), ENT_QUOTES, 'UTF-8') ?>" style="color: inherit; text-decoration: none;">
                            CANDIDAT <span class="sort-arrows"><?= $iconeTri('candidat') ?></span>
                        </a>
                    </th>
                    <th class="has-text-centered">
                        <a href="<?= htmlspecialchars($genererLienTri('cursus'), ENT_QUOTES, 'UTF-8') ?>" style="color: inherit; text-decoration: none;">
                            CURSUS & DIPLÔME <span class="sort-arrows"><?= $iconeTri('cursus') ?></span>
                        </a>
                    </th>
                    <th class="has-text-centered">CONTACT & NAISSANCE</th>
                    <th class="has-text-centered">
                        <a href="<?= htmlspecialchars($genererLienTri('statut'), ENT_QUOTES, 'UTF-8') ?>" style="color: inherit; text-decoration: none;">
                            STATUT DOSSIER <span class="sort-arrows"><?= $iconeTri('statut') ?></span>
                        </a>
                    </th>
                    <th class="has-text-centered">ACTIONS</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($candidatures)): ?>
                    <tr>
                        <td colspan="6" class="has-text-centered py-6 text-secondary-custom">
                            Aucune demande de candidature ne correspond à vos critères.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($candidatures as $candidature): ?>
                        <?php
                        $etat = $candidature->getEtat();
                        $modalId = "modalDossier" . $candidature->id;

                        $badgeConfig = match ($etat) {
                            EtatCandidature::ACCEPTE => [
                                    'bg' => '#DEF7EC',
                                    'text' => '#03543F',
                                    'label' => 'VALIDÉ',
                                    'dot' => '#8CC63F',
                                    'sousTexte' => 'Compte invité créé'
                            ],
                            EtatCandidature::REFUSE => [
                                    'bg' => '#FDE8E8',
                                    'text' => '#9B1C1C',
                                    'label' => 'REFUSÉ',
                                    'dot' => '#EF2D4D',
                                    'sousTexte' => 'Dossier clôturé'
                            ],
                            EtatCandidature::Doublon => [
                                    'bg' => '#E1EFFE',
                                    'text' => '#1E429F',
                                    'label' => 'DOUBLON',
                                    'dot' => '#0089BF',
                                    'sousTexte' => 'Fiche similaire détectée'
                            ],
                            default => [
                                    'bg' => '#FEF3C7',
                                    'text' => '#92400E',
                                    'label' => 'EN ATTENTE',
                                    'dot' => '#F59E0B',
                                    'sousTexte' => 'Déposé le ' . $candidature->formatDateDepot('d/m/Y')
                            ]
                        };
                        ?>
                        <tr>
                            <td class="is-vcentered has-text-centered">
                                <input type="checkbox" name="ids[]" form="formActionsGroupees"
                                       aria-label="Sélectionner la candidature"
                                       value="<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>"
                                       class="row-checkbox" style="width: 16px; height: 16px;">
                            </td>
                            <td class="is-vcentered has-text-centered nowrap-cell"
                                title="<?= htmlspecialchars($candidature->prenomCandidat . ' ' . $candidature->nomCandidat, ENT_QUOTES, 'UTF-8') ?>">
                                <p class="has-text-weight-bold" style="color: #202733;">
                                    <?= htmlspecialchars($candidature->prenomCandidat . ' ' . $candidature->nomCandidat, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <p class="is-size-7 text-secondary-custom">
                                    N° Étudiant : <?= $candidature->numEtudiant !== null ? htmlspecialchars((string)$candidature->numEtudiant, ENT_QUOTES, 'UTF-8') : 'Non précisé' ?>
                                </p>
                            </td>
                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <p class="has-text-weight-bold" style="color: #202733;">
                                    <?= htmlspecialchars(strtoupper((string)$candidature->diplome) . ' - ' . (string)$candidature->nomparcours, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <p class="is-size-7 text-secondary-custom">
                                    Promotion <?= htmlspecialchars($candidature->anneeObtention->format('Y'), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </td>
                            <td class="is-vcentered has-text-centered nowrap-cell"
                                title="<?= htmlspecialchars($candidature->email, ENT_QUOTES, 'UTF-8') ?>">
                                <p class="is-size-7">
                                    <a href="mailto:<?= htmlspecialchars($candidature->email, ENT_QUOTES, 'UTF-8') ?>"
                                       style="color: #3182CE; text-decoration: underline;">
                                        <?= htmlspecialchars($candidature->email, ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </p>
                                <p class="is-size-7 text-secondary-custom mt-1">
                                    Né(e) le <?= htmlspecialchars($candidature->formatDateNaissance('d/m/Y'), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </td>
                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <span class="tag is-rounded has-text-weight-bold mb-1"
                                      style="background-color: <?= $badgeConfig['bg'] ?>; color: <?= $badgeConfig['text'] ?>;">
                                    <?= $badgeConfig['label'] ?>
                                </span>
                                <p class="is-size-7 is-flex is-align-items-center is-justify-content-center" style="color: #202733;">
                                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background-color: <?= $badgeConfig['dot'] ?>; margin-right: 6px; flex-shrink: 0;"></span>
                                    <span><?= htmlspecialchars($badgeConfig['sousTexte'], ENT_QUOTES, 'UTF-8') ?></span>
                                </p>
                            </td>
                            <td class="is-vcentered has-text-centered actions-cell">
                                <div class="actions-wrapper">
                                    <?php if ($etat === EtatCandidature::ATTENTE || $etat === EtatCandidature::Doublon): ?>
                                        <form action="<?= UrlService::generateUrl("candidature", "accepter") ?>" method="POST" class="is-inline">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="button is-small btn-accept-custom has-text-weight-semibold">
                                                Accepter
                                            </button>
                                        </form>
                                        <form action="<?= UrlService::generateUrl("candidature", "refuser") ?>" method="POST" class="is-inline">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="button is-small btn-danger-custom has-text-weight-semibold">
                                                Refuser
                                            </button>
                                        </form>
                                        <span class="action-divider">|</span>
                                    <?php endif; ?>
                                    <button type="button" class="button is-small is-light"
                                            title="Inspecter le dossier"
                                            onclick="document.getElementById('<?= $modalId ?>').showModal()">
                                        <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                    </button>
                                </div>

                                <dialog id="<?= $modalId ?>" class="dossier-modal has-text-left">
                                    <div class="p-4 is-flex is-justify-content-space-between is-align-items-center" style="border-bottom: 1px solid #E5E7EB; background-color: #F9FAFB;">
                                        <h3 class="title is-5 mb-0" style="color: #202733;">
                                            Dossier de candidature #<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>
                                        </h3>
                                        <button type="button" class="delete" onclick="document.getElementById('<?= $modalId ?>').close()"></button>
                                    </div>
                                    <div class="p-5">
                                        <?php if ($etat === EtatCandidature::Doublon): ?>
                                            <div class="notification is-info is-light mb-4">
                                                <p class="has-text-weight-bold mb-1">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> Alerte Doublon détecté
                                                </p>
                                                <p class="is-size-7">
                                                    Un profil Alumni portant les mêmes informations existe déjà dans le référentiel. Vérifiez les coordonnées ci-dessous avant de fusionner ou de créer une fiche distincte.
                                                </p>
                                            </div>
                                        <?php endif; ?>
                                        <div class="columns is-multiline">
                                            <div class="column is-half">
                                                <p class="heading text-secondary-custom">Nom & Prénom</p>
                                                <p class="has-text-weight-semibold"><?= htmlspecialchars($candidature->prenomCandidat . ' ' . $candidature->nomCandidat, ENT_QUOTES, 'UTF-8') ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading text-secondary-custom">Date de naissance</p>
                                                <p class="has-text-weight-semibold"><?= htmlspecialchars($candidature->formatDateNaissance('d/m/Y'), ENT_QUOTES, 'UTF-8') ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading text-secondary-custom">Adresse email</p>
                                                <p class="has-text-weight-semibold"><?= htmlspecialchars($candidature->email, ENT_QUOTES, 'UTF-8') ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading text-secondary-custom">Numéro étudiant</p>
                                                <p class="has-text-weight-semibold"><?= $candidature->numEtudiant !== null ? htmlspecialchars((string)$candidature->numEtudiant, ENT_QUOTES, 'UTF-8') : 'Non renseigné' ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading text-secondary-custom">Diplôme & Parcours</p>
                                                <p class="has-text-weight-semibold"><?= htmlspecialchars(strtoupper((string)$candidature->diplome) . ' - ' . (string)$candidature->nomparcours, ENT_QUOTES, 'UTF-8') ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading text-secondary-custom">Année d'obtention</p>
                                                <p class="has-text-weight-semibold"><?= htmlspecialchars($candidature->anneeObtention->format('Y'), ENT_QUOTES, 'UTF-8') ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading text-secondary-custom">Date de dépôt</p>
                                                <p class="has-text-weight-semibold"><?= htmlspecialchars($candidature->formatDateDepot('d/m/Y'), ENT_QUOTES, 'UTF-8') ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading text-secondary-custom">Statut actuel</p>
                                                <span class="tag is-rounded has-text-weight-bold"
                                                      style="background-color: <?= $badgeConfig['bg'] ?>; color: <?= $badgeConfig['text'] ?>;">
                                                    <?= $badgeConfig['label'] ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-4 is-flex is-justify-content-flex-end is-align-items-center is-flex-wrap-wrap" style="border-top: 1px solid #E5E7EB; background-color: #F9FAFB; gap: 8px;">
                                        <?php if ($etat === EtatCandidature::Doublon): ?>
                                            <form action="<?= UrlService::generateUrl("candidature", "fusionner") ?>" method="POST">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button is-small btn-primary-custom has-text-weight-semibold">
                                                    Fusionner (Ajouter ce diplôme à la fiche existante)
                                                </button>
                                            </form>
                                            <form action="<?= UrlService::generateUrl("candidature", "creer-distinct") ?>" method="POST">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button is-small btn-accept-custom has-text-weight-semibold">
                                                    Créer une fiche distincte
                                                </button>
                                            </form>
                                            <form action="<?= UrlService::generateUrl("candidature", "refuser") ?>" method="POST">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button is-small btn-danger-custom has-text-weight-semibold">
                                                    Refuser
                                                </button>
                                            </form>
                                        <?php elseif ($etat === EtatCandidature::ATTENTE): ?>
                                            <form action="<?= UrlService::generateUrl("candidature", "accepter") ?>" method="POST">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button is-small btn-accept-custom has-text-weight-semibold">
                                                    Accepter le dossier
                                                </button>
                                            </form>
                                            <form action="<?= UrlService::generateUrl("candidature", "refuser") ?>" method="POST">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars((string)$candidature->id, ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button is-small btn-danger-custom has-text-weight-semibold">
                                                    Refuser le dossier
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <button type="button" class="button is-small is-light" onclick="document.getElementById('<?= $modalId ?>').close()">
                                            Fermer
                                        </button>
                                    </div>
                                </dialog>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="p-4 is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap" style="border-top: 1px solid #E5E7EB; background-color: #F9FAFB; border-radius: 0 0 8px 8px;">
            <form action="<?= UrlService::generateUrl("revision", "candidatures") ?>" method="GET" class="is-flex is-align-items-center">
                <?php if (!UrlService::canAccessWithUri()): ?>
                    <input type="hidden" name="controlleur" value="revision">
                    <input type="hidden" name="action" value="candidatures">
                <?php endif; ?>
                <input type="hidden" name="recherche" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="statut" value="<?= htmlspecialchars($filtreStatut, ENT_QUOTES, 'UTF-8') ?>">
                <span class="is-size-7 text-secondary-custom mr-2">Afficher par page :</span>
                <div class="select is-small">
                    <select name="parPage" aria-label="Nombre de candidatures par page" onchange="this.form.submit()">                        <option value="10" <?= $parPage === 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= $parPage === 25 ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= $parPage === 50 ? 'selected' : '' ?>>50</option>
                    </select>
                </div>
            </form>

            <form action="<?= UrlService::generateUrl("revision", "candidatures") ?>" method="GET" class="is-flex is-align-items-center">
                <?php if (!UrlService::canAccessWithUri()): ?>
                    <input type="hidden" name="controlleur" value="revision">
                    <input type="hidden" name="action" value="candidatures">
                <?php endif; ?>
                <input type="hidden" name="recherche" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="statut" value="<?= htmlspecialchars($filtreStatut, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="parPage" value="<?= htmlspecialchars((string)$parPage, ENT_QUOTES, 'UTF-8') ?>">
                <a href="<?= UrlService::generateUrl("revision", "candidatures", ["page" => max(1, $pageActuelle - 1), "parPage" => $parPage, "recherche" => $recherche, "statut" => $filtreStatut]) ?>"
                   class="button is-small is-white mr-2" <?= $pageActuelle <= 1 ? 'disabled' : '' ?>>
                    ◄ Précédent
                </a>
                <span class="is-size-7 text-secondary-custom mr-2">Page</span>
                <input class="input is-small mr-2 has-text-centered" type="number" name="page"
                       aria-label="Numéro de page"
                       min="1" max="<?= htmlspecialchars((string)$totalPages, ENT_QUOTES, 'UTF-8') ?>"
                       value="<?= htmlspecialchars((string)$pageActuelle, ENT_QUOTES, 'UTF-8') ?>"
                       style="width: 55px;">
                <span class="is-size-7 text-secondary-custom mr-2">sur <?= htmlspecialchars((string)$totalPages, ENT_QUOTES, 'UTF-8') ?></span>
                <button type="submit" class="button is-small is-light mr-2">Aller</button>
                <a href="<?= UrlService::generateUrl("revision", "candidatures", ["page" => min($totalPages, $pageActuelle + 1), "parPage" => $parPage, "recherche" => $recherche, "statut" => $filtreStatut]) ?>"
                   class="button is-small is-white" <?= $pageActuelle >= $totalPages ? 'disabled' : '' ?>>
                    Suivant ►
                </a>
            </form>
        </div>
    </div>
</div>

<script>
    const checkAll = document.getElementById('checkAll');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    const compteur = document.getElementById('compteurSelection');

    function mettreAJourCompteur() {
        const nbCoches = document.querySelectorAll('.row-checkbox:checked').length;
        compteur.textContent = `(${nbCoches} sélectionnée(s))`;
        checkAll.checked = checkboxes.length > 0 && nbCoches === checkboxes.length;
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            checkboxes.forEach(function (cb) {
                cb.checked = checkAll.checked;
            });
            mettreAJourCompteur();
        });
    }

    checkboxes.forEach(function (cb) {
        cb.addEventListener('change', mettreAJourCompteur);
    });
</script>