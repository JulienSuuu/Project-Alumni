<?php

use WebApp\HTML\DataObject\CriteriaBarConfig;
use WebApp\HTML\DataObject\FilterBarConfig;
use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\DataObject\TableHeaderConfig;
use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AlumniData;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Services\UrlService;

/**
 * @var UtilisateurData[]|AlumniData[] $utilisateurs
 * @var View $view
 * @var int $totalUtilisateurs
 * @var ?string $espaceLabel
 * @var ?string $titrePage
 * @var ?string $titreListe
 * @var ?int $colCount
 * @var ?string $extraButtons
 * @var ?FilterBarConfig $filterConfig
 * @var ?CriteriaBarConfig $criteriaBarConfig
 * @var ?TableHeaderConfig $tableHeaderConfig
 * @var ?Closure $renderRow
 */

$espaceLabel = $espaceLabel ?? 'ESPACE ADMINISTRATION';
$titrePage = $titrePage ?? 'Gestion des utilisateurs';
$titreListe = $titreListe ?? 'Utilisateurs enregistrés';
$colCount = $colCount ?? 5;
$extraButtons = $extraButtons ?? '';

$filterConfig = $filterConfig ?? null;
$criteriaBarConfig = $criteriaBarConfig ?? null;
$tableHeaderConfig = $tableHeaderConfig ?? null;
$rowRenderer = (isset($renderRow) && is_callable($renderRow)) ? $renderRow : null;

$pagination = PaginationConfig::fromRequest(
        controller: 'hub',
        action: 'utilisateurs',
        totalItems: $totalUtilisateurs ?? count($utilisateurs),
        filterKeys: ['recherche', 'role', 'tri', 'ordre', 'where']
);

$view->share('pagination', $pagination);
$view->addStyle("liste.css?v5");
?>

<?= UI::tag(label: $espaceLabel, figure: 'is_square', extraClasses: "has-text-weight-bold mb-2") ?>

    <div class="is-flex is-justify-content-space-between is-align-items-center mb-5" style="width: 100%;">
        <h1 class="title is-3 mb-0" style="color: #202733;"><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>
        <div class="is-flex" style="gap: 10px;">
            <?= $extraButtons ?>
            <?= UI::buttonLink(
                    "Tableau de bord",
                    url: UrlService::generateUrl("hub", "index"),
                    color: 'is-white',
                    faIcon: "fas fa-arrow-left",
                    extraClasses: "btn-border-custom",
            ) ?>
        </div>
    </div>

<?php if ($filterConfig !== null): ?>
    <div class="criteria-filter-anchor" style="width: 100%; position: relative;">
        <?= $view->render("composants/filter_bar", ['filterConfig' => $filterConfig]) ?>
    </div>
<?php endif; ?>

<?php if ($criteriaBarConfig !== null): ?>
    <div class="columns is-variable is-3 is-align-items-start" style="width: 100%; max-width: 100%;">
        <div class="column is-12-mobile is-4-tablet is-3-desktop criteria-sticky-col" style="max-width: 100%; box-sizing: border-box;">
            <?= $view->render("composants/criteria_bar", ['criteriaBarConfig' => $criteriaBarConfig]) ?>
        </div>
        <div class="column" style="min-width: 0; flex: 1;">
            <div class="surface-card" style="width: 100%; max-width: 100%;">
                <?= $view->render("composants/list_header", ['titreListe' => $titreListe]) ?>

                <div class="table-container mb-0" style="width: 100%;">
                    <table class="table is-fullwidth is-hoverable mb-0">
                        <?php if ($tableHeaderConfig !== null): ?>
                            <?= $view->render("composants/table_header", ['tableHeaderConfig' => $tableHeaderConfig]) ?>
                        <?php endif; ?>
                        <tbody>
                        <?php if (empty($utilisateurs)): ?>
                            <?= UI::emptyRow($colCount, "Aucun utilisateur ne correspond à vos critères") ?>
                        <?php elseif ($rowRenderer !== null): ?>
                            <?php foreach ($utilisateurs as $utilisateur): ?>
                                <?= $rowRenderer($utilisateur, $view) ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?= $view->render("composants/pagination_bar") ?>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="surface-card" style="width: 100%; max-width: 100%;">
        <?= $view->render("composants/list_header", ['titreListe' => $titreListe]) ?>

        <div class="table-container mb-0" style="width: 100%;">
            <table class="table is-fullwidth is-hoverable mb-0">
                <?php if ($tableHeaderConfig !== null): ?>
                    <?= $view->render("composants/table_header", ['tableHeaderConfig' => $tableHeaderConfig]) ?>
                <?php endif; ?>
                <tbody>
                <?php if (empty($utilisateurs)): ?>
                    <?= UI::emptyRow($colCount, "Aucun utilisateur ne correspond à vos critères") ?>
                <?php elseif ($rowRenderer !== null): ?>
                    <?php foreach ($utilisateurs as $utilisateur): ?>
                        <?= $rowRenderer($utilisateur, $view) ?>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?= $view->render("composants/pagination_bar") ?>
    </div>
<?php endif; ?>