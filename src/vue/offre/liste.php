<?php

use WebApp\HTML\DataObject\Builder\CriteriaBarBuilder;
use WebApp\HTML\DataObject\Builder\FilterBarBuilder;
use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Services\UrlService;

/**
 * @var array<int, array<string, mixed>> $offres
 * @var int $totalOffres
 * @var bool $estAlumni
 * @var bool $peutCreerOffre
 * @var array<string, string> $departements
 * @var array<string, string> $typesOffres
 * @var array<string, string> $niveaux
 * @var View $view
 */

$offres = $offres ?? [];
$departements = $departements ?? [];
$typesOffres = $typesOffres ?? [];
$niveaux = $niveaux ?? [];
$estAlumni = $estAlumni ?? false;
$peutCreerOffre = $peutCreerOffre ?? false;

$pagination = PaginationConfig::fromRequest(
    controller: 'hub',
    action: 'offres',
    totalItems: $totalOffres ?? count($offres),
    filterKeys: ['recherche', 'type', 'niveau', 'where'],
    defaultParPage: 6,
    pageSizes: [6, 12, 24]
);

$filterConfig = FilterBarBuilder::create(controller: 'hub', action: 'offres')
    ->withParPage($pagination->parPage)
    ->withSearch(
        placeholder: 'Rechercher par poste, entreprise, ville, mots-clés...',
        ariaLabel: 'Rechercher une offre'
    )
    ->addSelect(
        name: 'type',
        placeholder: 'Tous les types',
        options: $typesOffres,
        ariaLabel: 'Filtrer par type d\'offre'
    )
    ->addSelect(
        name: 'niveau',
        placeholder: 'Tous les niveaux',
        options: $niveaux,
        ariaLabel: 'Filtrer par niveau recherché'
    )
    ->withSubmitLabel('Rechercher')
    ->build();

$dateAujourdhui = (new \DateTimeImmutable('today'))->format('Y-m-d');

$criteriaBarConfig = CriteriaBarBuilder::create('filter-form')
    ->withTitle('Filtres')
    ->withActiveCriteria($_GET['where'] ?? [])
    ->withResetUrl(UrlService::generateUrl('hub', 'offres', ['parPage' => $pagination->parPage]))
    ->addField('titre', 'Intitulé du poste', ['equals', 'not_equals'], 'text', ['maxlength' => 150])
    ->addField('entreprise', 'Entreprise', ['equals', 'not_equals'], 'text', ['maxlength' => 120])
    ->addField('localisation', 'Localisation', ['equals', 'not_equals'], 'text', ['maxlength' => 120])
    ->addDateField('date_debut', 'Date de début souhaitée', ['equals', 'not_equals', 'inf', 'sup', 'between'])
    ->addDateField('date_fin', 'Fin de validité', ['equals', 'not_equals', 'inf', 'sup', 'between'])
    ->addDateField('date_publication', 'Date de dépôt', ['equals', 'not_equals', 'inf', 'sup', 'between'], constraints: [
        'max' => $dateAujourdhui,
    ])
    ->addOptionList("Type d'offre", 'type', $typesOffres)
    ->addOptionList('Niveau recherché', 'niveau', $niveaux)
    ->addOptionList('Département ciblé', 'departement', $departements)
    ->withSearchTexts(
        label: 'Critère de recherche',
        placeholder: 'Ex: Montpellier ou Capgemini',
        addButtonLabel: 'Ajouter'
    )
    ->withMaxHeight('52vh')
    ->build();

$view->share('pagination', $pagination);
$view->addStyle('liste.css?v5');
$view->addStyle('badges.css');
$view->addStyle('evenements.css');

$formatDate = static function (?string $dateStr): string {
    if (empty($dateStr)) {
        return 'Non précisée';
    }
    $timestamp = strtotime($dateStr);
    return $timestamp === false ? $dateStr : date('d/m/Y', $timestamp);
};
?>

<?= UI::tag(label: 'ESPACE OFFRES & OPPORTUNITÉS', figure: 'is-rounded', extraClasses: 'has-text-weight-bold mb-2') ?>

<div class="is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap mb-5" style="gap: 12px; width: 100%;">
    <div>
        <h1 class="title is-3 mb-1"><?= $estAlumni ? 'Mes offres en cours' : 'Catalogue des offres' ?></h1>
        <p class="is-size-7 text-secondary-custom">
            <?= $estAlumni
                ? 'Consultez les opportunités de stage, d\'alternance et d\'emploi que vous avez déposées pour le PREA et les départements.'
                : 'Consultez les opportunités de stage, d\'alternance et d\'emploi déposées par les alumni de l\'IUT.' ?>
        </p>
    </div>

    <div class="is-flex" style="gap: 10px;">
        <?php if ($peutCreerOffre): ?>
            <?= UI::buttonLink(
                label: 'Créer une offre',
                url: UrlService::generateUrl('hub', 'offres/formulaire'),
                color: '',
                faIcon: 'fas fa-plus',
                extraClasses: 'btn-primary-custom has-text-weight-semibold'
            ) ?>
        <?php endif; ?>
        <?= UI::buttonLink(
            label: 'Tableau de bord',
            url: UrlService::generateUrl('hub', 'index'),
            color: 'is-white',
            faIcon: 'fas fa-arrow-left',
            extraClasses: 'btn-border-custom'
        ) ?>
    </div>
</div>

<div class="criteria-filter-anchor" style="width: 100%; position: relative;">
    <?= $view->render('composants/filter_bar', ['filterConfig' => $filterConfig]) ?>
</div>

<div class="columns is-variable is-3 is-align-items-start" style="width: 100%; max-width: 100%;">
    <div class="column is-12-mobile is-4-tablet is-3-desktop criteria-sticky-col" style="max-width: 100%; box-sizing: border-box;">
        <?= $view->render('composants/criteria_bar', ['criteriaBarConfig' => $criteriaBarConfig]) ?>
    </div>

    <div class="column" style="min-width: 0; flex: 1;">
        <div class="surface-card" style="width: 100%; max-width: 100%;">
            <?= $view->render('composants/list_header', [
                'titreListe' => $estAlumni ? 'Mes offres enregistrées' : 'Offres enregistrées'
            ]) ?>

            <?php if (empty($offres)): ?>
                <div class="has-text-centered py-6 px-4">
                    <span class="icon is-large has-text-grey-light mb-2">
                        <i class="fas fa-briefcase fa-2x"></i>
                    </span>
                    <p class="has-text-weight-semibold mb-1">Aucune offre trouvée</p>
                    <p class="is-size-7 text-secondary-custom">
                        Aucune offre de stage, d'alternance ou d'emploi ne correspond à vos critères actuels.
                    </p>
                </div>
            <?php else: ?>
                <div class="p-4">
                    <div class="columns is-multiline">
                        <?php foreach ($offres as $offre): ?>
                            <?php
                            $offreId = (string)($offre['id'] ?? '');
                            $safeOffreId = preg_replace('/[^a-zA-Z0-9_-]/', '_', $offreId);
                            $modalId = 'modalOffre_' . $safeOffreId;
                            $titreOffre = (string)($offre['titre'] ?? 'Sans intitulé');
                            $entreprise = (string)($offre['nomEntrepriseRecrutante'] ?? 'Entreprise non précisée');
                            $localisation = (string)($offre['localisation'] ?? 'Non précisée');
                            $niveau = (string)($offre['niveauRecherche'] ?? 'Non précisé');

                            $etat = mb_strtolower((string)($offre['etat'] ?? 'ouverte'), 'UTF-8');
                            $badgeEtat = match ($etat) {
                                'expirée', 'expiree', 'expiré' => ['class' => 'badge-etat-suspendu', 'label' => 'EXPIRÉE'],
                                'clôturée', 'cloturee', 'archivée', 'archivé' => ['class' => 'badge-etat-inconnu', 'label' => 'CLÔTURÉE'],
                                default => ['class' => 'badge-etat-actif', 'label' => 'OUVERTE'],
                            };

                            $depsCibles = $offre['departements'] ?? [];
                            $dateDebutTxt = $formatDate($offre['dateDebut'] ?? null);
                            $dateFinTxt = $formatDate($offre['dateFin'] ?? null);
                            $datePubTxt = $formatDate($offre['datePublication'] ?? null);
                            ?>
                            <div class="column is-half">
                                <article class="event-card">
                                    <div class="event-card-body">
                                        <div class="is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap mb-3" style="gap: 6px;">
                                            <div class="tags mb-0" style="gap: 4px;">
                                                <?= UI::tag(
                                                    label: (string)($offre['type'] ?? 'Offre'),
                                                    figure: 'is-rounded',
                                                    color: 'is-info',
                                                    light: true,
                                                    icon: 'fas fa-briefcase',
                                                    extraClasses: 'has-text-weight-semibold mb-0'
                                                ) ?>
                                                <?= UI::tag(
                                                    label: $niveau,
                                                    figure: 'is-rounded',
                                                    color: 'is-link',
                                                    light: true,
                                                    icon: 'fas fa-user-graduate',
                                                    extraClasses: 'has-text-weight-semibold mb-0'
                                                ) ?>
                                            </div>

                                            <?= UI::tag(
                                                label: $badgeEtat['label'],
                                                figure: 'is-rounded',
                                                color: '',
                                                light: false,
                                                extraClasses: 'has-text-weight-bold ' . $badgeEtat['class']
                                            ) ?>
                                        </div>

                                        <h3 class="title is-5 mb-2" style="color: #202733;">
                                            <?= UI::e($titreOffre) ?>
                                        </h3>

                                        <div class="mb-3">
                                            <?= UI::contactLine('fas fa-building', 'Entreprise & Lieu', $entreprise . ' — ' . $localisation, 'mb-1') ?>
                                            <?= UI::contactLine('fas fa-calendar-day', 'Début souhaité', 'Début souhaité : ' . $dateDebutTxt, 'mb-1') ?>
                                            <?php if (!empty($offre['motsCles'])): ?>
                                                <?= UI::contactLine('fas fa-tags', 'Mots-clés', (string)$offre['motsCles'], 'mb-0') ?>
                                            <?php endif; ?>
                                        </div>

                                        <p class="event-description mb-4">
                                            <?= UI::e((string)($offre['description'] ?? '')) ?>
                                        </p>

                                        <div class="tags are-small mt-auto mb-0">
                                            <?php foreach ($depsCibles as $codeDep): ?>
                                                <?= UI::tag(
                                                    label: $departements[$codeDep] ?? (string)$codeDep,
                                                    figure: 'is-rounded',
                                                    color: '',
                                                    light: false,
                                                    icon: 'fas fa-graduation-cap',
                                                    extraClasses: 'badge-role-departement has-text-weight-semibold'
                                                ) ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <footer class="event-card-footer">
                                        <span class="is-size-7 text-secondary-custom">
                                            Valide jusqu'au <?= UI::e($dateFinTxt) ?>
                                        </span>

                                        <div class="event-card-actions">
                                            <button type="button"
                                                    class="button is-small btn-primary-custom"
                                                    onclick="document.getElementById('<?= UI::e($modalId) ?>').showModal()">
                                                <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                                <span>Détails</span>
                                            </button>
                                        </div>
                                    </footer>
                                </article>

                                <!-- Modale de détails de l'offre -->
                                <dialog id="<?= UI::e($modalId) ?>" class="event-modal has-text-left">
                                    <div class="p-4 is-flex is-justify-content-space-between is-align-items-center"
                                         style="border-bottom: 1px solid #E5E7EB; background-color: #F9FAFB;">
                                        <h3 class="title is-5 mb-0" style="color: #202733;">
                                            <?= UI::e($titreOffre) ?>
                                        </h3>
                                        <button type="button" class="delete" aria-label="Fermer"
                                                onclick="document.getElementById('<?= UI::e($modalId) ?>').close()"></button>
                                    </div>

                                    <div class="p-5">
                                        <div class="tags mb-4">
                                            <?= UI::tag(label: (string)($offre['type'] ?? 'Offre'), figure: 'is-rounded', color: 'is-info', light: true, icon: 'fas fa-briefcase', extraClasses: 'has-text-weight-semibold') ?>
                                            <?= UI::tag(label: 'Prérequis : ' . $niveau, figure: 'is-rounded', color: 'is-link', light: true, icon: 'fas fa-user-graduate', extraClasses: 'has-text-weight-semibold') ?>
                                            <?= UI::tag(label: $badgeEtat['label'], figure: 'is-rounded', color: '', light: false, extraClasses: 'has-text-weight-bold ' . $badgeEtat['class']) ?>
                                        </div>

                                        <div class="columns is-multiline mb-4">
                                            <div class="column is-half">
                                                <p class="heading">Entreprise qui recrute</p>
                                                <p class="has-text-weight-semibold"><?= UI::e($entreprise) ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading">Localisation</p>
                                                <p class="has-text-weight-semibold"><?= UI::e($localisation) ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading">Date de début souhaitée</p>
                                                <p class="has-text-weight-semibold"><?= UI::e($dateDebutTxt) ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading">Date de validité (expiration)</p>
                                                <p class="has-text-weight-semibold"><?= UI::e($dateFinTxt) ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading">Contact pour candidature</p>
                                                <p class="has-text-weight-semibold"><?= UI::e((string)($offre['contact'] ?? 'Non renseigné')) ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading">Déposée le</p>
                                                <p class="has-text-weight-semibold"><?= UI::e($datePubTxt) ?> par <?= UI::e((string)($offre['auteur'] ?? 'Alumni')) ?></p>
                                            </div>
                                            <?php if (!empty($offre['motsCles'])): ?>
                                                <div class="column is-full">
                                                    <p class="heading">Mots-clés</p>
                                                    <p class="has-text-weight-semibold"><?= UI::e((string)$offre['motsCles']) ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <div class="column is-full">
                                                <p class="heading">Département(s) ciblé(s)</p>
                                                <div class="tags are-small mt-1 mb-0">
                                                    <?php foreach ($depsCibles as $codeDep): ?>
                                                        <?= UI::tag(label: $departements[$codeDep] ?? (string)$codeDep, figure: 'is-rounded', color: '', light: false, extraClasses: 'badge-role-departement has-text-weight-semibold') ?>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                            <?php if (!empty($offre['fichierPDF'])): ?>
                                                <div class="column is-full">
                                                    <p class="heading">Fiche de poste associée (PDF)</p>
                                                    <span class="tag is-light is-medium mt-1" style="border: 1px solid #E5E7EB;">
                                                        <i class="fas fa-file-pdf has-text-danger mr-2"></i>
                                                        <?= UI::e((string)$offre['fichierPDF']) ?>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <hr class="my-4" style="background-color: #E5E7EB;">

                                        <p class="heading">Présentation du poste & Prérequis</p>
                                        <p style="white-space: pre-line; line-height: 1.6; color: #202733;">
                                            <?= UI::e((string)($offre['description'] ?? 'Aucune description renseignée.')) ?>
                                        </p>
                                    </div>

                                    <div class="p-4 is-flex is-justify-content-flex-end"
                                         style="border-top: 1px solid #E5E7EB; background-color: #F9FAFB;">
                                        <button type="button" class="button is-small is-light"
                                                onclick="document.getElementById('<?= UI::e($modalId) ?>').close()">
                                            Fermer
                                        </button>
                                    </div>
                                </dialog>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?= $view->render('composants/pagination_bar') ?>
        </div>
    </div>
</div>