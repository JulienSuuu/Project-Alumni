<?php

use WebApp\HTML\DataObject\Builder\ConfirmDialogBuilder;
use WebApp\HTML\DataObject\Builder\CriteriaBarBuilder;
use WebApp\HTML\DataObject\Builder\FilterBarBuilder;
use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Services\UrlService;

/**
 * @var array<int, array<string, mixed>> $evenements
 * @var int $totalEvenements
 * @var int $nbActives
 * @var int $nbSupprimees
 * @var string $onglet
 * @var bool $estAdmin
 * @var array<string, string> $departements
 * @var array<string, string> $typesEvenements
 * @var View $view
 *
 * @var int $parPage
 * @var int $totalPages
 * @var int $page
 */

$evenements = $evenements ?? [];
$departements = $departements ?? [];
$typesEvenements = $typesEvenements ?? [];
$estAdmin = $estAdmin ?? false;
$onglet = $onglet ?? 'actives';
$nbActives = $nbActives ?? count($evenements);
$nbSupprimees = $nbSupprimees ?? 0;

$pagination = PaginationConfig::fromRequest(
        controller: 'hub',
        action: 'evenements',
        totalItems: $totalEvenements ?? count($evenements),
        pageActuelle: $page,
        parPage: $parPage,
        totalPages: $totalPages,
        filterKeys: ['recherche', 'departement', 'type', 'onglet', 'where'],
        pageSizes: [6, 12, 24]
);

$optionsDepartements = ['GLOBAL' => 'Portée globale (PREA)'] + $departements;

$filterConfig = FilterBarBuilder::create(controller: 'hub', action: 'evenements')
        ->withParPage($pagination->parPage)
        ->withSearch(
                placeholder: 'Rechercher un événement par titre, description, auteur...',
                ariaLabel: 'Rechercher une publication d\'événement'
        )
        ->addSelect(
                name: 'departement',
                placeholder: 'Tous les départements',
                options: $optionsDepartements,
                ariaLabel: 'Filtrer par département'
        )
        ->addSelect(
                name: 'type',
                placeholder: 'Tous les types',
                options: $typesEvenements,
                ariaLabel: 'Filtrer par type d\'événement'
        )
        ->withSubmitLabel('Rechercher')
        ->build();

$dateAujourdhui = (new \DateTimeImmutable('today'))->format('Y-m-d');

$criteriaBarConfig = CriteriaBarBuilder::create('filter-form')
        ->withTitle('Filtres')
        ->withActiveCriteria($_GET['where'] ?? [])
        ->withResetUrl(UrlService::generateUrl('hub', 'evenements', ['parPage' => $pagination->parPage, 'onglet' => $onglet]))
        ->addField('titre', 'Titre', ['equals', 'not_equals'], 'text', ['maxlength' => 120])
        ->addField('auteur', 'Publié par', ['equals', 'not_equals'], 'text', ['maxlength' => 100])
        ->addDateField('date_debut', 'Date de début', ['equals', 'not_equals', 'inf', 'sup', 'between'])
        ->addDateField('date_fin', 'Date de fin', ['equals', 'not_equals', 'inf', 'sup', 'between'])
        ->addDateField('date_publication', 'Date de publication', ['equals', 'not_equals', 'inf', 'sup', 'between'], constraints: [
                'max' => $dateAujourdhui,
        ])
        ->addOptionList("Type d'événement", 'type', $typesEvenements)
        ->addOptionList('Département ciblé', 'departements',  $optionsDepartements, operator: "exists")
        ->withSearchTexts(
                label: 'Critère de recherche',
                placeholder: 'Ex: Forum ou PREA',
                addButtonLabel: 'Ajouter'
        )
        ->withMaxHeight('52vh')
        ->build();

$view->share('pagination', $pagination);
$view->addStyle('liste.css?v5');
$view->addStyle('badges.css');
$view->addStyle('evenements.css');

$paramsOnglet = $pagination->queryParams;
unset($paramsOnglet['onglet']);
$paramsOnglet['parPage'] = $pagination->parPage;

$urlOngletActives = UrlService::generateUrl('hub', 'evenements', array_merge($paramsOnglet, ['onglet' => 'actives']));
$urlOngletSupprimees = UrlService::generateUrl('hub', 'evenements', array_merge($paramsOnglet, ['onglet' => 'supprimees']));

$formatDate = static function (string|\DateTimeInterface|null $date, bool $avecHeure = false): string {
    if (empty($date)) {
        return 'Non précisée';
    }
    if ($date instanceof \DateTimeInterface) {
        return $date->format($avecHeure ? 'd/m/Y à H\hi' : 'd/m/Y');
    }
    $timestamp = strtotime($date);
    return $timestamp === false ? $date : date($avecHeure ? 'd/m/Y à H\hi' : 'd/m/Y', $timestamp);
};
?>

<?= UI::tag(label: "PUBLICATIONS D'ÉVÉNEMENTS", figure: 'is-rounded', extraClasses: 'has-text-weight-bold mb-2') ?>

<div class="is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap mb-5" style="gap: 12px; width: 100%;">
    <div>
        <h1 class="title is-3 mb-1">Publications d'événements</h1>
        <p class="is-size-7 text-secondary-custom">
            Retrouvez les conférences, tables rondes, interventions et rencontres proposées par le PREA et les départements.
        </p>
    </div>

    <div class="is-flex" style="gap: 10px;">

            <?= UI::buttonLink(
                    label: 'Nouvel événement',
                    url: UrlService::generateUrl('hub', 'evenements/formulaire'),
                    color: '',
                    faIcon: 'fas fa-plus',
                    extraClasses: 'btn-primary-custom has-text-weight-semibold'
            ) ?>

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
            <?php if ($estAdmin): ?>
                <div class="tabs event-tabs mb-0">
                    <ul>
                        <li class="<?= $onglet === 'actives' ? 'is-active' : '' ?>">
                            <a href="<?= UI::e($urlOngletActives) ?>">
                                <span class="icon is-small"><i class="fas fa-calendar-check"></i></span>
                                <span>Publications publiées</span>
                                <span class="tag is-rounded is-light ml-2"><?= (int)$nbActives ?></span>
                            </a>
                        </li>
                        <li class="<?= $onglet === 'supprimees' ? 'is-active' : '' ?>">
                            <a href="<?= UI::e($urlOngletSupprimees) ?>">
                                <span class="icon is-small"><i class="fas fa-trash-alt"></i></span>
                                <span>Publications supprimées</span>
                                <span class="tag is-rounded is-danger is-light ml-2"><?= (int)$nbSupprimees ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $view->render('composants/list_header', [
                    'titreListe' => $onglet === 'supprimees' ? "Publications d'événements supprimées" : "Publications d'événements"
            ]) ?>

            <?php if (empty($evenements)): ?>
                <div class="has-text-centered py-6 px-4">
                    <span class="icon is-large has-text-grey-light mb-2">
                        <i class="fas fa-calendar-times fa-2x"></i>
                    </span>
                    <p class="has-text-weight-semibold mb-1">
                        <?= $onglet === 'supprimees' ? "Aucune publication d'événement supprimée" : "Aucune publication d'événement trouvée" ?>
                    </p>
                    <p class="is-size-7 text-secondary-custom">
                        Aucun événement ne correspond à vos critères de recherche actuels.
                    </p>
                </div>
            <?php else: ?>
                <div class="p-4">
                    <div class="columns is-multiline">
                        <?php foreach ($evenements as $event): ?>
                            <?php
                            $eventId = (string)($event['id'] ?? '');
                            $safeEventId = preg_replace('/[^a-zA-Z0-9_-]/', '_', $eventId);
                            $modalId = 'modalEvenement_' . $safeEventId;
                            $modalDeleteId = 'modalDeleteEvenement_' . $safeEventId;
                            $titreEvent = (string)($event['titre'] ?? 'Sans titre');

                            $etat = mb_strtolower((string)($event['etat'] ?? 'ouvert'), 'UTF-8');
                            $estSupprime = ($etat === 'supprimé' || $etat === 'supprime');

                            $badgeEtat = match ($etat) {
                                'supprimé', 'supprime' => ['class' => 'badge-etat-archive', 'label' => 'SUPPRIMÉ'],
                                'expiré', 'expire'     => ['class' => 'badge-etat-suspendu', 'label' => 'EXPIRÉ'],
                                'clôturé', 'cloture', 'archivé', 'archive' => ['class' => 'badge-etat-inconnu', 'label' => 'CLÔTURÉ'],
                                default                => ['class' => 'badge-etat-actif', 'label' => 'OUVERT'],
                            };

                            $depsCibles = $event['departements'] ?? [];
                            $dateDebutTxt = $formatDate($event['dateDebut'] ?? null, true);
                            $dateFinTxt = $formatDate($event['dateFin'] ?? null, true);
                            $datePubTxt = $formatDate($event['datePublication'] ?? null, false);

                            $peutSupprimer = $estAdmin && !$estSupprime;
                            ?>
                            <div class="column is-half">
                                <article class="event-card <?= $estSupprime ? 'event-card--deleted' : '' ?>">
                                    <div class="event-card-body">
                                        <div class="is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap mb-3" style="gap: 6px;">
                                            <?= UI::tag(
                                                    label: (string)($event['type'] ?? 'Événement'),
                                                    figure: 'is-rounded',
                                                    color: 'is-info',
                                                    light: true,
                                                    icon: 'fas fa-calendar-alt',
                                                    extraClasses: 'has-text-weight-semibold'
                                            ) ?>

                                            <?= UI::tag(
                                                    label: $badgeEtat['label'],
                                                    figure: 'is-rounded',
                                                    color: '',
                                                    light: false,
                                                    extraClasses: 'has-text-weight-bold ' . $badgeEtat['class']
                                            ) ?>
                                        </div>

                                        <h3 class="title is-5 mb-2" style="color: #202733;">
                                            <?= UI::e($titreEvent) ?>
                                        </h3>

                                        <div class="mb-3">
                                            <?= UI::contactLine('fas fa-clock', 'Date de début', 'Début : ' . $dateDebutTxt, 'mb-1') ?>
                                            <?= UI::contactLine('fas fa-user-tie', 'Auteur', 'Publié par ' . (string)($event['auteur'] ?? 'IUT') . ' le ' . $datePubTxt, 'mb-0') ?>
                                        </div>

                                        <p class="event-description mb-4">
                                            <?= UI::e((string)($event['description'] ?? '')) ?>
                                        </p>

                                        <div class="tags are-small mt-auto mb-0">
                                            <?php if (empty($depsCibles)): ?>
                                                <?= UI::tag(
                                                        label: 'Tous les départements (PREA)',
                                                        figure: 'is-rounded',
                                                        color: '',
                                                        light: false,
                                                        icon: 'fas fa-globe',
                                                        extraClasses: 'badge-role-prea has-text-weight-semibold'
                                                ) ?>
                                            <?php else: ?>
                                                <?php foreach ($depsCibles as $codeDep): ?>
                                                    <?= UI::tag(
                                                            label: $departements[$codeDep] ?? (string)$codeDep,
                                                            figure: 'is-rounded',
                                                            color: '',
                                                            light: false,
                                                            icon: 'fas fa-building',
                                                            extraClasses: 'badge-role-departement has-text-weight-semibold'
                                                    ) ?>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <footer class="event-card-footer">
                                        <span class="is-size-7 text-secondary-custom">
                                            Fin : <?= UI::e($dateFinTxt) ?>
                                        </span>

                                        <div class="event-card-actions">
                                            <button type="button"
                                                    class="button is-small btn-primary-custom"
                                                    onclick="document.getElementById('<?= UI::e($modalId) ?>').showModal()">
                                                <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                                <span>Voir les détails</span>
                                            </button>

                                            <?php if ($peutSupprimer): ?>
                                                <button type="button"
                                                        class="button is-small btn-danger-custom"
                                                        title="Supprimer cette publication"
                                                        onclick="document.getElementById('<?= UI::e($modalDeleteId) ?>').showModal()">
                                                    <span class="icon is-small"><i class="fas fa-trash-alt"></i></span>
                                                    <span>Supprimer</span>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </footer>
                                </article>

                                <!-- Modale de détails -->
                                <dialog id="<?= UI::e($modalId) ?>" class="event-modal has-text-left">
                                    <div class="p-4 is-flex is-justify-content-space-between is-align-items-center"
                                         style="border-bottom: 1px solid #E5E7EB; background-color: #F9FAFB;">
                                        <h3 class="title is-5 mb-0" style="color: #202733;">
                                            <?= UI::e($titreEvent) ?>
                                        </h3>
                                        <button type="button" class="delete" aria-label="Fermer"
                                                onclick="document.getElementById('<?= UI::e($modalId) ?>').close()"></button>
                                    </div>

                                    <div class="p-5">
                                        <div class="tags mb-4">
                                            <?= UI::tag(
                                                    label: (string)($event['type'] ?? 'Événement'),
                                                    figure: 'is-rounded',
                                                    color: 'is-info',
                                                    light: true,
                                                    icon: 'fas fa-calendar-alt',
                                                    extraClasses: 'has-text-weight-semibold'
                                            ) ?>
                                            <?= UI::tag(
                                                    label: $badgeEtat['label'],
                                                    figure: 'is-rounded',
                                                    color: '',
                                                    light: false,
                                                    extraClasses: 'has-text-weight-bold ' . $badgeEtat['class']
                                            ) ?>
                                        </div>

                                        <div class="columns is-multiline mb-4">
                                            <div class="column is-half">
                                                <p class="heading">Date de début</p>
                                                <p class="has-text-weight-semibold"><?= UI::e($dateDebutTxt) ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading">Date de fin</p>
                                                <p class="has-text-weight-semibold"><?= UI::e($dateFinTxt) ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading">Publié par</p>
                                                <p class="has-text-weight-semibold"><?= UI::e((string)($event['auteur'] ?? 'IUT')) ?></p>
                                            </div>
                                            <div class="column is-half">
                                                <p class="heading">Date de publication</p>
                                                <p class="has-text-weight-semibold"><?= UI::e($datePubTxt) ?></p>
                                            </div>
                                            <div class="column is-full">
                                                <p class="heading">Département(s) ciblé(s)</p>
                                                <div class="tags are-small mt-1 mb-0">
                                                    <?php if (empty($depsCibles)): ?>
                                                        <?= UI::tag(label: 'Tous les départements (Portée globale PREA)', figure: 'is-rounded', color: '', light: false, extraClasses: 'badge-role-prea has-text-weight-semibold') ?>
                                                    <?php else: ?>
                                                        <?php foreach ($depsCibles as $codeDep): ?>
                                                            <?= UI::tag(label: $departements[$codeDep] ?? (string)$codeDep, figure: 'is-rounded', color: '', light: false, extraClasses: 'badge-role-departement has-text-weight-semibold') ?>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="my-4" style="background-color: #E5E7EB;">

                                        <p class="heading">Description</p>
                                        <p style="white-space: pre-line; line-height: 1.6; color: #202733;">
                                            <?= UI::e((string)($event['description'] ?? 'Aucune description renseignée.')) ?>
                                        </p>
                                    </div>

                                    <div class="p-4 is-flex is-justify-content-flex-end is-align-items-center"
                                         style="border-top: 1px solid #E5E7EB; background-color: #F9FAFB; gap: 8px;">
                                        <?php if ($peutSupprimer): ?>
                                            <button type="button"
                                                    class="button is-small btn-danger-custom"
                                                    onclick="document.getElementById('<?= UI::e($modalId) ?>').close(); document.getElementById('<?= UI::e($modalDeleteId) ?>').showModal();">
                                                <span class="icon is-small"><i class="fas fa-trash-alt"></i></span>
                                                <span>Supprimer</span>
                                            </button>
                                        <?php endif; ?>
                                        <button type="button" class="button is-small is-light"
                                                onclick="document.getElementById('<?= UI::e($modalId) ?>').close()">
                                            Fermer
                                        </button>
                                    </div>
                                </dialog>

                                <!-- Modale de confirmation de suppression -->
                                <?php if ($peutSupprimer): ?>
                                    <?php
                                    $dialogConfig = ConfirmDialogBuilder::create($modalDeleteId)
                                            ->withTitle("Confirmer la suppression")
                                            ->withContent(
                                                    message: "Êtes-vous sûr de vouloir supprimer la publication d'événement :",
                                                    subject: $titreEvent . ' (' . (string)($event['auteur'] ?? 'IUT') . ') ?'
                                            )
                                            ->withWarning("Cette publication sera retirée de l'affichage pour les utilisateurs mais restera consultable dans l'onglet « Publications supprimées » côté administrateur.")
                                            ->withPostAction(
                                                    actionUrl: UrlService::generateUrl('admin', 'evenements/supprimer'),
                                                    hiddenInputs: ['id' => $eventId]
                                            )
                                            ->withButtons(confirmLabel: 'Oui, supprimer')
                                            ->build();
                                    ?>
                                    <?= $view->render('composants/confirm_dialog', ['dialogConfig' => $dialogConfig]) ?>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?= $view->render('composants/pagination_bar') ?>
        </div>
    </div>
</div>