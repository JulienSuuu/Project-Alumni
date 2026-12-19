<?php

use WebApp\HTML\DataObject\Builder\CriteriaBarBuilder;
use WebApp\HTML\DataObject\Builder\FilterBarBuilder;
use WebApp\HTML\DataObject\Builder\TableHeaderBuilder;
use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\config\UserQueryConfig;
use WebApp\Services\UrlService;

/**
 * @var UtilisateurData[] $utilisateurs
 * @var View $view
 * @var int $totalUtilisateurs
 * @var array $whereCriteria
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
    filterKeys: ['recherche', 'role', 'tri', 'ordre', 'where'],
);

$filterConfig = FilterBarBuilder::create(controller: 'hub', action: 'utilisateurs')
    ->withParPage($pagination->parPage)
    ->withSearch(
        placeholder: 'Rechercher par nom, prénom, email...',
        ariaLabel: 'Rechercher par nom, prénom, email'
    )
    ->addSelect(
        name: 'role',
        placeholder: 'Départements et Alumnis',
        options: Role::forPrea(),
        ariaLabel: 'Filtrer par rôle',
    )
    ->withFlash(__DIR__ . '/../flash.php')
    ->build();

$tableHeaderConfig = TableHeaderBuilder::create()
    ->withSortContext('hub', 'utilisateurs', $pagination->parPage, ['recherche', 'role', 'where'])
    ->addSortableColumn('UTILISATEUR', 'nom')
    ->addColumn('EMAIL & CONTACT')
    ->addSortableColumn('RÔLE', 'role')
    ->addColumn('ÉTAT DU COMPTE')
    ->addColumn('ACTIONS')
    ->build();

$criteriaBarConfig = CriteriaBarBuilder::create('filter-form')
        ->withActiveCriteria($_GET['where'] ?? [])
        ->addField('id', 'Identifiant', ['equals', 'not_equals', 'inf', 'sup', 'between'])
        ->addField('nom', 'Nom', ['equals', 'not_equals'])
        ->addField('prenom', 'Prenom', ['equals', 'not_equals'])
        ->addField('email', 'Email', ['equals', 'not_equals'])
        ->build();

$renderRow = static function (UtilisateurData $utilisateur) use ($view): string {
    $roleName = $utilisateur->getRole()->name;
    $isValidated = $utilisateur->isValidated();
    $etat = $utilisateur->getEtat();
    $profilUrl = UrlService::generateUrl('hub', 'utilisateurs/profil', ['id' => $utilisateur->getId()]);

    ob_start();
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

                <a href="<?= $profilUrl ?>"
                   class="has-text-weight-bold is-flex is-justify-content-center is-align-items-center"
                   style="color: #202733; flex: 1; padding-right: 42px;"
                   title="Voir le profil de l'utilisateur">
                    <span><?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom(), ENT_QUOTES, 'UTF-8') ?></span>
                    <?= UI::icon('fas fa-id-card fa-xs', 'has-text-info is-small ml-1') ?>
                </a>
            </div>

            <p class="is-size-7 text-secondary-custom mb-0">
                #<?= htmlspecialchars($utilisateur->getId(), ENT_QUOTES, 'UTF-8') ?>
            </p>
        </td>

        <td class="is-vcentered has-text-centered nowrap-cell">
            <div class="is-inline-flex is-align-items-start">
                <?= UI::contactLine('fas fa-envelope', 'Email', $utilisateur->getEmail(), 'mb-0') ?>
                <?= UI::icon(
                    $isValidated ? 'fas fa-check' : 'fas fa-xmark',
                    'is-small has-text-' . ($isValidated ? 'success' : 'danger') . ' ml-1 sup-icon',
                    $isValidated ? 'Email vérifié' : 'Email non vérifié'
                ) ?>
            </div>

            <hr class="my-1 mx-auto cell-divider">

            <?= UI::contactLine(
                'fas fa-phone',
                'Téléphone',
                $utilisateur->getNumeroTelephone() !== null ?  $utilisateur->getNumeroTelephone() : null,
                'text-secondary-custom is-justify-content-center mb-0',
                'Non renseigné'
            ) ?>
        </td>

        <td class="is-vcentered has-text-centered nowrap-cell">
            <?= $view->render('composants/role_badge.php', ['roleName' => $roleName]) ?>
        </td>

        <td class="is-vcentered has-text-centered nowrap-cell">
            <?= $view->render('composants/etat_utilisateur_badge.php', ['etat' => $etat]) ?>

            <hr class="my-1 mx-auto cell-divider">

            <?= UI::contactLine(
                'fas fa-clock',
                'Inactivité',
                $utilisateur->getTempInactivite() !== null ?  $utilisateur->getTempInactivite() : null,
                'text-secondary-custom is-justify-content-center mb-0',
                'Jamais Connecté'
            ) ?>
        </td>

        <td class="is-vcentered has-text-centered nowrap-cell">
            <span class="is-size-7 text-secondary-custom">Aucune action</span>
        </td>
    </tr>
    <?php
    return (string) ob_get_clean();
};

$view->share('pagination', $pagination);

echo $view->render('utilisateur/liste', [
    'espaceLabel' => 'ESPACE PRÉA',
    'titrePage' => 'Consultation des utilisateurs',
    'titreListe' => 'Utilisateurs enregistrés',
    'colCount' => 5,
    'extraButtons' => '',
    'filterConfig' => $filterConfig,
    'criteriaBarConfig' => $criteriaBarConfig,
    'tableHeaderConfig' => $tableHeaderConfig,
    'utilisateurs' => $utilisateurs,
    'totalUtilisateurs' => $totalUtilisateurs,
    'renderRow' => $renderRow,
]);
