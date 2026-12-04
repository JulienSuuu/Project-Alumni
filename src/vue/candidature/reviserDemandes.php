<?php

use WebApp\HTML\DataObject\Builder\actions\SimpleActionMenuBuilder;
use WebApp\HTML\DataObject\Builder\CriteriaBarBuilder;
use WebApp\HTML\DataObject\Builder\FilterBarBuilder;
use WebApp\HTML\DataObject\Builder\TableHeaderBuilder;
use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\UiHelper as Ui;
use WebApp\HTML\View;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Services\UrlService;

/**
 * @var View $view
 * @var CandidatureDTO[] $candidatures
 * @var array<int, array<string, mixed>> $conflitsDoublons
 */
$candidatures = $candidatures ?? [];
$conflitsDoublons = $conflitsDoublons ?? [];

$pageActuelle = $pageActuelle ?? max(1, (int)($_GET['page'] ?? 1));
$parPage = $parPage ?? (int)($_GET['parPage'] ?? 10);
$recherche = $recherche ?? trim($_GET['recherche'] ?? '');
$tri = $tri ?? ($_GET['tri'] ?? 'date');
$ordre = $ordre ?? ($_GET['ordre'] ?? 'DESC');

$columnsCount = 6;

$pagination = PaginationConfig::fromRequest(
        controller: 'revision',
        action: 'candidatures',
        totalItems: $totalCandidatures ?? count($candidatures),
        filterKeys: ['recherche', 'tri', 'ordre', 'where', 'criteres']
);

$filterConfig = FilterBarBuilder::create('revision', 'candidatures')
        ->withParPage($pagination->parPage)
        ->withSearch(
                placeholder: 'Rechercher par nom, par prénom, par email...',
                ariaLabel: 'Rechercher par nom, par prénom, par email...'
        )
        ->withFlash(__DIR__ . '/../flash.php')
        ->build();

$tableHeaderConfig = TableHeaderBuilder::create()
        ->withSortContext('revision', 'candidatures', $pagination->parPage, ['recherche', 'where'])
        ->addColumn('')
        ->addSortableColumn('CANDIDAT', 'candidat')
        ->addSortableColumn('CURSUS & DIPLÔME', 'cursus')
        ->addColumn('CONTACT & NAISSANCE')
        ->addSortableColumn('STATUT DOSSIER', 'statut')
        ->addColumn('ACTIONS')
        ->build();


$dateNaissanceMin = new \DateTimeImmutable('today -100 years')->format('Y-m-d');
$dateAujourdhui = new \DateTimeImmutable('today')->format('Y-m-d');
$anneeCourante = (int)new \DateTimeImmutable('today')->format('Y');

$criteriaBarConfig = CriteriaBarBuilder::create()
        ->withTitle('Filtres')
        ->forForm('filter-form')
        ->withActiveCriteria($_GET['where'] ?? [])
        ->withResetUrl(UrlService::generateUrl('revision', 'candidatures', ['parPage' => $pagination->parPage]))
        ->addField('id', 'Identifiant', null, 'number', [
                'min' => 1,
                'step' => 1,
        ])
        ->addField('nom_candidat', 'Nom', CriteriaBarBuilder::$EQUALS_OPERATORS_GROUP, 'text', [
                'maxlength' => 100,
        ])
        ->addField('prenom_candidat', 'Prenom', CriteriaBarBuilder::$EQUALS_OPERATORS_GROUP, 'text', [
                'maxlength' => 100,
        ])
        ->addField('email_candidat', 'Email', CriteriaBarBuilder::$EQUALS_OPERATORS_GROUP, 'email', [
                'maxlength' => 255,
        ])
        ->addDateField('date_naissance_candidat', 'Date de Naissance', constraints: [
                'min' => $dateNaissanceMin,
                'max' => $dateAujourdhui,
        ])
        ->addField('num_etudiant_candidat', 'N°étudiant', constraints: [
                'maxlength' => 8,
                'pattern' => '[1-9][0-9]{7}',
                'inputmode' => 'numeric',
        ])
        ->addField('diplome_candidat', 'Diplome', CriteriaBarBuilder::$EQUALS_OPERATORS_GROUP, 'text', [
                'maxlength' => 80,
        ])
        ->addField('parcours_candidat', 'Parcours', CriteriaBarBuilder::$EQUALS_OPERATORS_GROUP, 'text', [
                'maxlength' => 120,
        ])
        ->addField('annee_obtention', "Année d'obtention", null, 'number', [
                'min' => 1969,
                'max' => $anneeCourante,
                'step' => 1,
        ])
        ->addDateField('date_depot', 'Date de Depot', null, 'date', [
                'max' => $dateAujourdhui,
        ])
        ->addOptionList("Etat Candidature", 'etat', EtatCandidature::forSelect())
        ->withSearchTexts("Critère de recherche")
        ->withMaxHeight('52vh')
        ->build();

$view->share('pagination', $pagination);
$view->addStyle('liste.css?v5');



$erreurModale = Session::getInstance()->popOrNull("erreur_modale_candidature");
?>

<style>
    .actions-wrapper {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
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
    dialog.dossier-modal::backdrop {
        background: rgba(32, 39, 51, 0.45);
    }
</style>

<?php if (!empty($erreurModale)): ?>
        <dialog id="modalErreurCandidature" class="dossier-modal has-text-left">
            <div class="p-4 is-flex is-justify-content-space-between is-align-items-center" style="background-color: #FDE8E8; border-bottom: 1px solid #E5E7EB;">
                <h3 class="title is-5 mb-0" style="color: #9B1C1C;">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Action impossible
                </h3>
                <button type="button" class="delete" onclick="document.getElementById('modalErreurCandidature').close()"></button>
            </div>
            <div class="p-5">
                <p style="white-space: pre-line;"><?= Ui::e($erreurModale) ?></p>
                <p class="is-size-7 has-text-grey mt-3">
                    Aucune modification n'a été enregistrée. Vous pouvez refuser ce dossier ou le traiter depuis la fenêtre de doublon.
                </p>
            </div>
            <div class="p-4 is-flex is-justify-content-flex-end" style="background-color: #F9FAFB; border-top: 1px solid #E5E7EB;">
                <button type="button" class="button is-small btn-danger-custom" onclick="document.getElementById('modalErreurCandidature').close()">
                    Compris
                </button>
            </div>
        </dialog>
        <script>
            const modalErreur = document.getElementById('modalErreurCandidature');
            if (modalErreur) {
                modalErreur.showModal();
            }
        </script>
    <?php endif; ?>

    <span class="tag is-info is-light has-text-weight-bold mb-2">ESPACE DÉPARTEMENT & ADMINISTRATION</span>
    <div class="is-flex is-justify-content-space-between is-align-items-center mb-5">
        <h1 class="title is-3 mb-0">Gestion des demandes de candidature</h1>
        <a href="<?= UrlService::generateUrl("hub", "index") ?>" class="button is-white" style="border: 1px solid #D1D5DB;">
            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
            <span>Tableau de bord</span>
        </a>
    </div>

    <?php if ($filterConfig !== null): ?>
        <div class="criteria-filter-anchor" style="width: 100%; position: relative;">
            <?= $view->render("composants/filter_bar", ['filterConfig' => $filterConfig]) ?>
        </div>
    <?php endif; ?>

    <!-- Actions groupées -->
    <form id="formActionsGroupees" action="<?= UrlService::generateUrl("candidature", "action-groupee") ?>" method="POST">
        <input type="hidden" name="action_type" id="inputActionType" value="">
        <div class="surface-card p-4 mb-4 is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap">
            <label class="checkbox is-flex is-align-items-center">
                <input type="checkbox" id="checkAll" class="mr-2">
                <span class="has-text-weight-semibold mr-1">Tout cocher / décocher</span>
                <span class="has-text-grey is-size-7" id="compteurSelection">(0 sélectionnée(s))</span>
            </label>
            <div class="buttons mb-0">
                <button type="submit" class="button btn-accept-custom is-small" onclick="document.getElementById('inputActionType').value='accepter';">
                    <span class="icon is-small"><i class="fas fa-check"></i></span>
                    <span>Valider la sélection</span>
                </button>
                <button type="submit" class="button btn-danger-custom is-small" onclick="document.getElementById('inputActionType').value='refuser';">
                    <span class="icon is-small"><i class="fas fa-trash-alt"></i></span>
                    <span>Refuser la sélection</span>
                </button>
            </div>
        </div>
    </form>
<div class="columns is-variable is-3 is-align-items-start" style="width: 100%; max-width: 100%;">

    <div class="column is-12-mobile is-4-tablet is-3-desktop criteria-sticky-col" style="max-width: 100%; box-sizing: border-box;">
        <?= $view->render("composants/criteria_bar", ['criteriaBarConfig' => $criteriaBarConfig]) ?>
    </div
    <div class="column" style="min-width: 0; flex: 1;">
        <div class="surface-card" style="width: 100%; max-width: 100%;">
            <?= $view->render("composants/list_header", ['titreListe' => 'Candidatures enregistrées']) ?>
            <div class="table-container mb-0">
                <table class="table is-fullwidth is-hoverable mb-0">
                    <?= $view->render("composants/table_header", ['tableHeaderConfig' => $tableHeaderConfig]) ?>
                    <tbody>
                    <?php if (empty($candidatures)): ?>
                        <?= UI::emptyRow($columnsCount, "Aucune Candidature ne correspond à vos critères") ?>
                    <?php else: ?>
                        <?php foreach ($candidatures as $candidature): ?>
                            <?php
                            $etat = $candidature->getEtat();
                            $modalId = "modalDossier" . $candidature->id;
                            $nomComplet = $candidature->prenomCandidat . ' ' . $candidature->nomCandidat;
                            $cursus = strtoupper((string)$candidature->diplome) . ' - ' . (string)$candidature->nomparcours;

                            $conflit = $conflitsDoublons[$candidature->id] ?? null;
                            $alumniExistant = $conflit['alumniExistant'] ?? null;
                            $autresCandidatures = $conflit['autresCandidatures'] ?? [];
                            $memeEmailQueCompte = $conflit['memeEmailQueCompte'] ?? false;

                            $badge = match ($etat) {
                                EtatCandidature::ACCEPTE => ['bg' => '#DEF7EC', 'text' => '#03543F', 'label' => 'VALIDÉ', 'sousTexte' => 'Compte invité créé'],
                                EtatCandidature::REFUSE  => ['bg' => '#FDE8E8', 'text' => '#9B1C1C', 'label' => 'REFUSÉ', 'sousTexte' => 'Dossier clôturé'],
                                EtatCandidature::Doublon => ['bg' => '#E1EFFE', 'text' => '#1E429F', 'label' => 'DOUBLON', 'sousTexte' => 'Revue manuelle requise'],
                                default                  => ['bg' => '#FEF3C7', 'text' => '#92400E', 'label' => 'EN ATTENTE', 'sousTexte' => 'Déposé le ' . $candidature->formatDateDepot('d/m/Y')],
                            };
                            ?>
                            <tr>
                                <td class="is-vcentered has-text-centered">
                                    <input type="checkbox" name="ids[]" form="formActionsGroupees"
                                           aria-label="Sélectionner la candidature"
                                           value="<?= (int)$candidature->id ?>" class="row-checkbox">
                                </td>

                                <td class="is-vcentered has-text-centered nowrap-cell" title="<?= Ui::e($nomComplet) ?>">
                                    <p class="has-text-weight-bold"><?= Ui::e($nomComplet) ?></p>
                                    <p class="is-size-7 has-text-grey">
                                        N° Étudiant : <?= $candidature->numEtudiant !== null ? Ui::e((string)$candidature->numEtudiant) : 'Non précisé' ?>
                                    </p>
                                </td>

                                <td class="is-vcentered has-text-centered nowrap-cell">
                                    <p class="has-text-weight-bold"><?= Ui::e($cursus) ?></p>
                                    <p class="is-size-7 has-text-grey">Promotion <?= Ui::e($candidature->anneeObtention->format('Y')) ?></p>
                                </td>

                                <td class="is-vcentered has-text-centered nowrap-cell" title="<?= Ui::e($candidature->email) ?>">
                                    <p class="is-size-7">
                                        <a href="mailto:<?= Ui::e($candidature->email) ?>"><?= Ui::e($candidature->email) ?></a>
                                    </p>
                                    <p class="is-size-7 has-text-grey mt-1">
                                        Né(e) le <?= Ui::e($candidature->formatDateNaissance('d/m/Y')) ?>
                                    </p>
                                </td>

                                <td class="is-vcentered has-text-centered nowrap-cell">
                                    <span class="tag is-rounded has-text-weight-bold mb-1"
                                          style="background-color: <?= $badge['bg'] ?>; color: <?= $badge['text'] ?>;">
                                        <?= $badge['label'] ?>
                                    </span>
                                    <p class="is-size-7 has-text-grey"><?= Ui::e($badge['sousTexte']) ?></p>
                                </td>

                                <td class="is-vcentered has-text-centered">
                                    <div class="actions-wrapper">
                                        <?php if ($etat === EtatCandidature::ATTENTE): ?>
                                        <form action="<?= UrlService::generateUrl("candidature", "accepter") ?>" method="POST">
                                            <input type="hidden" name="id" value="<?= $candidature->id ?>">
                                            <button
                                                    type="submit"
                                                    class="button is-small btn-accept-custom"
                                                    title="Accepter"
                                                    aria-label="Accepter"
                                            >
                                                <span class="icon is-small"><i class="fas fa-check"></i></span>
                                            </button>
                                        </form>
                                        <form action="<?= UrlService::generateUrl("candidature", "refuser") ?>" method="POST">
                                            <input type="hidden" name="id" value="<?= $candidature->id ?>">
                                            <button
                                                    type="submit"
                                                    class="button is-small btn-danger-custom"
                                                    title="Refuser"
                                                    aria-label="Refuser"
                                            >
                                                <span class="icon is-small"><i class="fas fa-xmark"></i></span>
                                            </button>
                                        </form>
                                        <?php elseif ($etat === EtatCandidature::Doublon): ?>
                                            <button type="button" class="button is-small btn-primary-custom"
                                                    onclick="document.getElementById('<?= $modalId ?>').showModal()">
                                                <span class="icon is-small"><i class="fas fa-code-branch"></i></span>
                                                <span>Traiter le doublon</span>
                                            </button>
                                        <?php endif; ?>

                                        <button type="button" class="button is-small is-light" title="Inspecter le dossier"
                                                onclick="document.getElementById('<?= $modalId ?>').showModal()">
                                            <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                        </button>
                                    </div>

                                    <!-- Modale d'inspection et traitement des doublons -->
                                    <dialog id="<?= $modalId ?>" class="dossier-modal has-text-left">
                                        <div class="p-4 is-flex is-justify-content-space-between is-align-items-center" style="background-color: #F9FAFB; border-bottom: 1px solid #E5E7EB;">
                                            <h3 class="title is-5 mb-0">Dossier #<?= (int)$candidature->id ?></h3>
                                            <button type="button" class="delete" onclick="document.getElementById('<?= $modalId ?>').close()"></button>
                                        </div>

                                        <div class="p-5">
                                            <?php if ($etat === EtatCandidature::Doublon): ?>
                                                <div class="notification is-info is-light mb-4">
                                                    <p class="has-text-weight-bold mb-2">
                                                        <i class="fas fa-exclamation-circle mr-1"></i> Doublon détecté
                                                    </p>

                                                    <?php if ($alumniExistant !== null): ?>
                                                        <p class="is-size-7 mb-2">Une fiche <strong>Alumni existante</strong> correspond à cette candidature :</p>
                                                        <div class="box p-3 mb-2">
                                                            <p class="is-size-7 mb-1">
                                                                <strong>Identité :</strong> <?= Ui::e($alumniExistant['prenom'] . ' ' . $alumniExistant['nom']) ?>
                                                                (Né(e) le <?= Ui::e(date('d/m/Y', strtotime((string)$alumniExistant['datenaissance']))) ?>)
                                                            </p>
                                                            <p class="is-size-7 mb-1">
                                                                <strong>Email :</strong> <?= Ui::e((string)$alumniExistant['email']) ?>
                                                                <?php if (!empty($alumniExistant['emailsecondaire'])): ?>
                                                                    | <strong>Secondaire :</strong> <?= Ui::e((string)$alumniExistant['emailsecondaire']) ?>
                                                                <?php endif; ?>
                                                            </p>
                                                            <p class="is-size-7 mb-1">
                                                                <strong>N° Étudiant :</strong> <?= !empty($alumniExistant['numetudiant']) ? Ui::e((string)$alumniExistant['numetudiant']) : 'Non renseigné' ?>
                                                            </p>
                                                            <p class="is-size-7 mb-0">
                                                                <strong>Diplôme(s) actuel(s) :</strong>
                                                                <?php if (!empty($alumniExistant['parcours'])): ?>
                                                                    <?php foreach ($alumniExistant['parcours'] as $idx => $p): ?>
                                                                        <?= $idx > 0 ? ' ; ' : '' ?>
                                                                        <?= Ui::e(strtoupper((string)$p['diplomeparcours']) . ' ' . $p['nomparcours'] . ' (' . $p['nomdepartement'] . ', ' . $p['anneeobtention'] . ')') ?>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    Aucun parcours rattaché
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                    <?php else: ?>
                                                        <p class="is-size-7 mb-2">
                                                            Aucun compte Alumni n'existe encore, mais d'autres candidatures en attente ont des informations similaires.
                                                            Validez d'abord un premier dossier pour créer le compte, puis vous pourrez fusionner les autres diplômes dessus.
                                                        </p>
                                                    <?php endif; ?>

                                                    <?php if (!empty($autresCandidatures)): ?>
                                                        <p class="is-size-7 has-text-weight-semibold mt-2 mb-1">
                                                            Autre(s) candidature(s) similaire(s) en attente (<?= count($autresCandidatures) ?>) :
                                                        </p>
                                                        <ul class="is-size-7 pl-4" style="list-style-type: disc;">
                                                            <?php foreach ($autresCandidatures as $autre): ?>
                                                                <li>
                                                                    <strong>#<?= (int)$autre->id ?></strong> —
                                                                    <?= Ui::e($autre->prenomCandidat . ' ' . $autre->nomCandidat) ?>
                                                                    (<?= Ui::e($autre->email) ?>) —
                                                                    <?= Ui::e(strtoupper((string)$autre->diplome) . ' ' . (string)$autre->nomparcours . ' ' . $autre->anneeObtention->format('Y')) ?>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>

                                            <div class="columns is-multiline">
                                                <div class="column is-half">
                                                    <p class="heading">Nom & Prénom</p>
                                                    <p class="has-text-weight-semibold"><?= Ui::e($nomComplet) ?></p>
                                                </div>
                                                <div class="column is-half">
                                                    <p class="heading">Date de naissance</p>
                                                    <p class="has-text-weight-semibold"><?= Ui::e($candidature->formatDateNaissance('d/m/Y')) ?></p>
                                                </div>
                                                <div class="column is-half">
                                                    <p class="heading">Adresse email</p>
                                                    <p class="has-text-weight-semibold"><?= Ui::e($candidature->email) ?></p>
                                                </div>
                                                <div class="column is-half">
                                                    <p class="heading">Numéro étudiant</p>
                                                    <p class="has-text-weight-semibold"><?= $candidature->numEtudiant !== null ? Ui::e((string)$candidature->numEtudiant) : 'Non renseigné' ?></p>
                                                </div>
                                                <div class="column is-half">
                                                    <p class="heading">Diplôme & Parcours</p>
                                                    <p class="has-text-weight-semibold"><?= Ui::e($cursus) ?></p>
                                                </div>
                                                <div class="column is-half">
                                                    <p class="heading">Année d'obtention</p>
                                                    <p class="has-text-weight-semibold"><?= Ui::e($candidature->anneeObtention->format('Y')) ?></p>
                                                </div>
                                                <div class="column is-half">
                                                    <p class="heading">Date de dépôt</p>
                                                    <p class="has-text-weight-semibold"><?= Ui::e($candidature->formatDateDepot('d/m/Y')) ?></p>
                                                </div>
                                                <div class="column is-half">
                                                    <p class="heading">Statut actuel</p>
                                                    <span class="tag is-rounded has-text-weight-bold"
                                                          style="background-color: <?= $badge['bg'] ?>; color: <?= $badge['text'] ?>;">
                                                        <?= $badge['label'] ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="p-4 is-flex is-justify-content-flex-end is-flex-wrap-wrap" style="background-color: #F9FAFB; border-top: 1px solid #E5E7EB; gap: 8px;">
                                            <?php if ($etat === EtatCandidature::Doublon): ?>
                                                <?php if ($alumniExistant !== null): ?>
                                                    <form action="<?= UrlService::generateUrl("candidature", "fusionner") ?>" method="POST">
                                                        <input type="hidden" name="id" value="<?= (int)$candidature->id ?>">
                                                        <button type="submit" class="button is-small btn-primary-custom">Fusionner</button>
                                                    </form>
                                                    <?php if (!$memeEmailQueCompte): ?>
                                                        <form action="<?= UrlService::generateUrl("candidature", "creer-distinct") ?>" method="POST">
                                                            <input type="hidden" name="id" value="<?= (int)$candidature->id ?>">
                                                            <button type="submit" class="button is-small btn-accept-custom">Créer une fiche distincte</button>
                                                        </form>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <form action="<?= UrlService::generateUrl("candidature", "accepter") ?>" method="POST">
                                                        <input type="hidden" name="id" value="<?= (int)$candidature->id ?>">
                                                        <button type="submit" class="button is-small btn-accept-custom">Accepter (Créer le compte)</button>
                                                    </form>
                                                <?php endif; ?>

                                                <form action="<?= UrlService::generateUrl("candidature", "refuser") ?>" method="POST">
                                                    <input type="hidden" name="id" value="<?= (int)$candidature->id ?>">
                                                    <button type="submit" class="button is-small btn-danger-custom">Refuser</button>
                                                </form>
                                            <?php elseif ($etat === EtatCandidature::ATTENTE): ?>
                                                <form action="<?= UrlService::generateUrl("candidature", "accepter") ?>" method="POST">
                                                    <input type="hidden" name="id" value="<?= (int)$candidature->id ?>">
                                                    <button type="submit" class="button is-small btn-accept-custom">Accepter</button>
                                                </form>
                                                <form action="<?= UrlService::generateUrl("candidature", "refuser") ?>" method="POST">
                                                    <input type="hidden" name="id" value="<?= (int)$candidature->id ?>">
                                                    <button type="submit" class="button is-small btn-danger-custom">Refuser</button>
                                                </form>
                                            <?php endif; ?>

                                            <button type="button" class="button is-small is-light" onclick="document.getElementById('<?= $modalId ?>').close()">Fermer</button>
                                        </div>
                                    </dialog>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?= $view->render("composants/pagination_bar") ?>
        </div>
    </div>
</div>

<script>
    const checkAll = document.getElementById('checkAll');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    const compteur = document.getElementById('compteurSelection');

    function majCompteur() {
        const nb = document.querySelectorAll('.row-checkbox:checked').length;
        compteur.textContent = '(' + nb + ' sélectionnée(s))';
        checkAll.checked = checkboxes.length > 0 && nb === checkboxes.length;
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            checkboxes.forEach(cb => cb.checked = checkAll.checked);
            majCompteur();
        });
    }

    checkboxes.forEach(cb => cb.addEventListener('change', majCompteur));
</script>