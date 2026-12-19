<?php

use WebApp\HTML\DataObject\Builder\actions\SimpleActionMenuBuilder;
use WebApp\HTML\DataObject\Builder\CriteriaBarBuilder;
use WebApp\HTML\DataObject\Builder\FilterBarBuilder;
use WebApp\HTML\DataObject\Builder\TableHeaderBuilder;
use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AlumniData;
use WebApp\Services\UrlService;

/**
 * @var AlumniData[] $utilisateurs
 * @var View $view
 * @var int $totalUtilisateurs
 *
 * @var int $page
 * @var int $parPage
 * @var int $totalPages
 */

$pagination = PaginationConfig::fromRequest(
        controller: 'hub',
        action: 'utilisateurs',
        totalItems: $totalUtilisateurs ?? count($utilisateurs),
        pageActuelle: $page,
        parPage: $parPage,
        totalPages: $totalPages,
        filterKeys: ['recherche', 'tri', 'ordre', 'where']
);

$filterConfig = FilterBarBuilder::create(controller: 'hub', action: 'utilisateurs')
        ->withParPage($pagination->parPage)
        ->withSearch(
                placeholder: 'Rechercher un alumni par nom, prénom, email...',
                ariaLabel: 'Rechercher un alumni'
        )
        ->withFlash(__DIR__ . '/../flash.php')
        ->build();

$tableHeaderConfig = TableHeaderBuilder::create()
        ->withSortContext('hub', 'utilisateurs', $pagination->parPage, ['recherche', 'where'])
        ->addSortableColumn('ALUMNI', 'nom')
        ->addColumn('EMAIL & CONTACT')
        ->addColumn('PARCOURS')
        ->addColumn('ACTIONS')
        ->build();

$criteriaBarConfig = CriteriaBarBuilder::create('filter-form')
        ->withActiveCriteria($_GET['where'] ?? [])
        ->addField('nom', 'Nom', ['equals', 'not_equals'])
        ->addField('prenom', 'Prénom', ['equals', 'not_equals'])
        ->addField('email', 'Email', ['equals', 'not_equals'])
        ->build();

$view->share('pagination', $pagination);

$renderRow = static function (AlumniData $alumni) use ($view): string {
    $profilUrl = UrlService::generateUrl('hub', 'utilisateurs/profil', ['id' => $alumni->getId()]);
    $nomComplet = htmlspecialchars($alumni->getPrenom() . ' ' . $alumni->getNom(), ENT_QUOTES, 'UTF-8');
    $idText = htmlspecialchars( $alumni->getNumEtudiant() !== null ? 'n°'.$alumni->getNumEtudiant() : 'Non spécifié', ENT_QUOTES, 'UTF-8');
    $parcoursList =  $alumni->getParcoursList();
    $askedToBeArchive = $alumni->askedToBeArchived();
    $actionMenuConfig = SimpleActionMenuBuilder::create()->addLink(
            label: 'voir profil',
            icon: 'fas fa-eye',
            url : $profilUrl,
            askedToBeArchived: $askedToBeArchive
    )->build();

    ob_start();
    ?>
    <tr>
        <td class="is-vcentered has-text-centered nowrap-cell">
            <div class="is-flex is-align-items-center" style="position: relative; min-height: 32px;">
                <div style="flex-shrink: 0; z-index: 1;">
                    <?= UI::avatar(
                            photoUrl: $alumni->getPhotoProfil(),
                            initiales: $alumni->getInitiales(),
                            size: 36,
                            font_size: 0.85
                    ) ?>
                </div>
                <a href="<?= $profilUrl ?>"
                   class="has-text-weight-bold is-flex is-justify-content-center is-align-items-center"
                   style="color: #202733; flex: 1; padding-right: 42px;">
                    <span><?= $nomComplet ?></span>
                    <?= UI::icon('fas fa-id-card fa-xs', 'has-text-info is-small ml-1') ?>
                </a>
            </div>
            <p class="is-size-7 text-secondary-custom mb-0"><?= $idText ?></p>
        </td>

        <td class="is-vcentered has-text-centered nowrap-cell">
            <?= UI::contactLine(
                    'fas fa-envelope',
                    'Email',
                    $alumni->getEmail(),
                    'is-justify-content-center mb-0'
            ) ?>
            <hr class="my-1 mx-auto cell-divider">
            <?= UI::contactLine(
                    'fas fa-phone',
                    'Téléphone',
                    $alumni->getNumeroTelephone() !== null ? (string) $alumni->getNumeroTelephone() : null,
                    'text-secondary-custom is-justify-content-center mb-0',
                    'Non renseigné'
            ) ?>
        </td>

        <td class="is-vcentered" style="width: 310px; max-width: 310px;">
            <?php if ($parcoursList !== []): ?>
                <div style="max-height: 92px; overflow-y: auto; overflow-x: hidden; min-width: 0; padding-right: 4px;">
                    <div class="is-flex is-flex-direction-column" style="gap: 6px;">
                        <?php foreach ($parcoursList as $item): ?>
                            <?php
                            $parcours = $item->getParcours();
                            $description = $parcours?->description ?? 'Inconnu';
                            $diplome = $parcours?->getDiplome()?->description ?? null;
                            $annee = $item->anneeObtention ?? 'Non spécifié';
                            ?>
                            <div class="is-flex is-align-items-center is-justify-content-space-between"
                                 style="gap: 8px; background-color: #f4f6f9; border: 1px solid #e2e8f0; border-radius: 10px; padding: 6px 10px; font-size: 0.8rem; line-height: 1.25;">
                                <div style="min-width: 0; color: #1e293b; overflow-wrap: anywhere;">
                                    <div><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></div>
                                    <?php if ($diplome !== null && trim($diplome) !== ''): ?>
                                        <div class="text-secondary-custom" style="font-size: 0.72rem; margin-top: 2px;">
                                            <?= htmlspecialchars($diplome, ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <span class="tag is-rounded is-light is-info"
                                      style="flex-shrink: 0; font-weight: 600; font-size: 0.72rem;">
                            <?= htmlspecialchars($annee, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <p class="has-text-centered text-secondary-custom mb-0 fas" style="font-size: 0.85rem;">
                    <?= htmlspecialchars($alumni->getDepartements() ?? 'Non renseigné', ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
        </td>

        <td class="is-vcentered has-text-centered nowrap-cell">
            <?= $view->render('composants/row_action', ['actionMenuConfig' => $actionMenuConfig]) ?>
        </td>
    </tr>
    <?php
    return (string) ob_get_clean();
};

$view->share('pagination', $pagination);


echo $view->render('utilisateur/liste', [
        'espaceLabel' => 'ESPACE DÉPARTEMENT',
        'titrePage' => 'Alumni de mon département',
        'titreListe' => 'Alumni rattachés',
        'colCount' => 4,
        'filterConfig' => $filterConfig,
        'criteriaBarConfig' => $criteriaBarConfig,
        'tableHeaderConfig' => $tableHeaderConfig,
        'utilisateurs' => $utilisateurs,
        'totalUtilisateurs' => $totalUtilisateurs,
        'headerActionsHtml' => '',
        'renderRow' => $renderRow,
]);