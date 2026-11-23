<?php

use WebApp\HTML\DataObject\Builder\actions\UtilisateurActionMenuBuilder;
use WebApp\HTML\DataObject\Builder\FilterBarBuilder;
use WebApp\HTML\DataObject\Builder\TableHeaderBuilder;
use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Services\UrlService;

/**
 * @var UtilisateurData[] $utilisateurs
 * @var View $view
 * @var int $totalUtilisateurs
 */


$pagination = PaginationConfig::fromRequest(
        controller: 'admin',
        action: 'utilisateurs',
        totalItems: $totalUtilisateurs ?? count($utilisateurs),
        filterKeys: ['recherche', 'role', 'tri', 'ordre']
);

$filterConfig = FilterBarBuilder::create(controller:"admin", action:"utilisateurs")
        ->withParPage($pagination->parPage)
        ->withSearch(
                placeholder: 'Rechercher par nom, prénom, email...',
                ariaLabel: 'Rechercher par nom, prénom, email'
        )
        ->addSelect(
                name: "role",
                placeholder: 'Tous les rôles',
                options: Role::forSelect(),
                ariaLabel: 'Filtrer par rôle',
        )
        ->withFlash(__DIR__ . '/../flash.php')
        ->build();

$tableHeaderConfig = TableHeaderBuilder::create()
        ->withSortContext('admin', 'utilisateurs', $pagination->parPage, ['recherche', 'role'])
        ->addSortableColumn('UTILISATEUR', 'nom')
        ->addColumn('EMAIL & CONTACT')
        ->addSortableColumn('RÔLE', 'role')
        ->addColumn('ÉTAT DU COMPTE')
        ->addColumn('ACTIONS')
        ->build();

$view->share('pagination', $pagination); // 2 composants l'utilise donc on le partage pour cette vue

$view->addStyle("liste.css?v4");
?>

<div class="container">
    <?= UI::tag(label:"ESPACE ADMINISTRATION", figure: 'is_square', extraClasses: "has-text-weight-bold mb-2") ?>


    <div class="is-flex is-justify-content-space-between is-align-items-center mb-5">
        <h1 class="title is-3 mb-0" style="color: #202733;">Gestion des utilisateurs</h1>
        <div class="is-flex" style="gap: 10px;">
            <?= Ui::buttonLink(
                    label: "Nouvel Utilisateur",
                    url: UrlService::generateUrl("admin", "utilisateurs/creation"),
                    color: '',
                    faIcon: "fas fa-user-plus",
                    extraClasses: "btn-primary-custom has-text-weight-semibold"
            ) ?>
            <?=Ui::buttonLink(
                    "Tableau de bord",
                    url: UrlService::generateUrl("hub", "index"),
                    color: 'is-white',
                    faIcon: "fas fa-arrow-left",
                    extraClasses: "btn-border-custom",
            ) ?>
        </div>
    </div>

    <?= $view->render("composants/filter_bar", ['filterConfig'=> $filterConfig])?>

    <div class="surface-card">
        <?= $view->render("composants/list_header", ['titreListe' => 'Utilisateurs enregistrés'])?>

        <div class="table-container mb-0">
            <table class="table is-fullwidth is-hoverable mb-0">
                <?=$view->render("composants/table_header", ['tableHeaderConfig'=>$tableHeaderConfig])?>
                <tbody>
                <?php if (empty($utilisateurs)): ?>
                    <?= UI::emptyRow(5, "Aucun utilisateur ne correspond à vos critères") ?>
                <?php else: ?>
                    <?php foreach ($utilisateurs as $utilisateur): ?>
                        <?php
                        $modalDeleteId = "modalDeleteUser" . $utilisateur->getId();
                        $roleName = $utilisateur->getRole()->name;
                        $isValidated = $utilisateur->isValidated();
                        ?>
                        <tr>
                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <div class="is-flex is-align-items-center" style="position: relative; min-height: 32px;">
                                    <div style="flex-shrink: 0; z-index: 1;">
                                        <?= UI::avatar(
                                                photoUrl: $utilisateur->getPhotoProfil(),
                                                initiales: $utilisateur->getInitiales(),
                                                size: 36,
                                                font_size: 0.85
                                        ) ?>
                                    </div>

                                    <a href="<?= UrlService::generateUrl("hub", "utilisateurs/profil", ["id" => $utilisateur->getId()]) ?>"
                                       class="has-text-weight-bold is-flex is-justify-content-center is-align-items-center"
                                       style="color: #202733; flex: 1; padding-right: 42px;"
                                       title="Voir le profil de l'utilisateur">
                                        <span><?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom(), ENT_QUOTES, 'UTF-8') ?></span>
                                        <?=Ui::icon('fas fa-id-card fa-xs', 'has-text-info is-small ml-1')?>
                                    </a>
                                </div>

                                <p class="is-size-7 text-secondary-custom mb-0">
                                    #<?= htmlspecialchars((string)$utilisateur->getId(), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </td>

                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <div class="is-inline-flex is-align-items-start">
                                    <?= Ui::contactLine('fas fa-envelope', 'Email', $utilisateur->getEmail(), 'mb-0') ?>
                                    <?= Ui::icon(
                                            $isValidated ? 'fas fa-check' : 'fas fa-xmark',
                                            'is-small has-text-' . ($isValidated ? 'success' : 'danger') . ' ml-1 sup-icon',
                                            $isValidated ? 'Email vérifié' : 'Email non vérifié'
                                    ) ?>
                                </div>

                                <hr class="my-1 mx-auto cell-divider">

                                <?= Ui::contactLine(
                                        'fas fa-phone',
                                        'Téléphone',
                                        $utilisateur->getNumeroTelephone() !== null ? (string) $utilisateur->getNumeroTelephone() : null,
                                        'text-secondary-custom is-justify-content-center mb-0',
                                        'Non renseigné'
                                ) ?>
                            </td>

                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <?= $view->render("composants/role_badge.php", ["roleName" => $roleName]) ?>
                            </td>

                            <?php
                            $etat = $utilisateur->getEtat();
                            $actionMenuConfig = UtilisateurActionMenuBuilder::forUtilisateur($utilisateur, $modalDeleteId);
                            $dialogConfig = UtilisateurActionMenuBuilder::deleteDialogForUtilisateur($utilisateur, $modalDeleteId);
                            ?>

                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <?= $view->render("composants/etat_utilisateur_badge.php", ['etat' => $etat]) ?>

                                <hr class="my-1 mx-auto cell-divider">

                                <?= Ui::contactLine(
                                        'fas fa-clock',
                                        'Inactivité',
                                        $utilisateur->getTempInactivite() !== null ? (string) $utilisateur->getTempInactivite() : null,
                                        'text-secondary-custom is-justify-content-center mb-0',
                                        'Jamais Connecté'
                                ) ?>
                            </td>

                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <?=$view->render("composants/row_action", ["actionMenuConfig" => $actionMenuConfig])?>
                                <?=$view->render("composants/confirm_dialog", ["dialogConfig" => $dialogConfig])?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?=$view->render("composants/pagination_bar") ?>
    </div>
</div>