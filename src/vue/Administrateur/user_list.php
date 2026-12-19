<?php

use WebApp\HTML\DataObject\Builder\actions\UtilisateurActionMenuBuilder;
use WebApp\HTML\DataObject\Builder\CriteriaBarBuilder;
use WebApp\HTML\DataObject\Builder\FilterBarBuilder;
use WebApp\HTML\DataObject\Builder\TableHeaderBuilder;
use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Services\UrlService;

/**
 * @var UtilisateurData[] $utilisateurs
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
                placeholder: 'Rechercher par nom, prénom, email...',
                ariaLabel: 'Rechercher par nom, prénom, email'
        )
        ->withFlash(__DIR__ . '/../flash.php')
        ->build();

$tableHeaderConfig = TableHeaderBuilder::create()
        ->withSortContext('hub', 'utilisateurs', $pagination->parPage, ['recherche', 'where'])
        ->addSortableColumn('UTILISATEUR', 'nom')
        ->addColumn('EMAIL & CONTACT')
        ->addSortableColumn('RÔLE', 'role')
        ->addColumn('ÉTAT DU COMPTE')
        ->addColumn('ACTIONS')
        ->build();

$criteriaBarConfig = CriteriaBarBuilder::create('#filtre-utilisateurs')
        ->withTitle('Filtres')
        ->withActiveCriteria($_GET['where'] ?? [])
        ->forForm('filter-form')
        ->withResetUrl(UrlService::generateUrl('hub', 'utilisateurs', ['parPage'=>$pagination->parPage]))
        ->addField('id', 'Identifiant', ['equals', 'not_equals'])
        ->addField('nom', 'Nom', ['equals', 'not_equals'])
        ->addField('prenom', 'Prenom', ['equals', 'not_equals'])
        ->addField('email', 'Email', ['equals', 'not_equals'])
        ->addOption('true', 'demande d\'archivage','toArchive', count: 0)
        ->addOptionList(
                groupLabel: 'Rôles',
                field: 'role',
                items: Role::forSelect(),
                operator: 'equals',
                multiple: true,
        )
        ->addOptionList(
                groupLabel: 'Etats',
                field: 'etat',
                items: EtatUtilisateur::forSelect(),
                operator: 'equals',
                multiple: true,
        )
        ->withSearchTexts(
                label: 'Critère de recherche',
                placeholder: 'Ex: Dupont ou 2022',
                addButtonLabel: 'Ajouter',
        )
        ->withMaxHeight('52vh')
        ->build();

$extraButtons = Ui::buttonLink(
    label: 'Nouvel Utilisateur',
    url: UrlService::generateUrl('admin', 'utilisateurs/creation'),
    color: '',
    faIcon: 'fas fa-user-plus',
    extraClasses: 'btn-primary-custom has-text-weight-semibold'
);

$renderRow = static function (UtilisateurData $utilisateur) use ($view): string {
    $modalDeleteId = 'modalDeleteUser' . $utilisateur->getId();
    $roleName = $utilisateur->getRole()->name;
    $isValidated = $utilisateur->isValidated();
    $etat = $utilisateur->getEtat();
    $actionMenuConfig = UtilisateurActionMenuBuilder::forUtilisateur($utilisateur, $modalDeleteId);
    $dialogConfig = UtilisateurActionMenuBuilder::deleteDialogForUtilisateur($utilisateur, $modalDeleteId);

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

                <a href="<?= UrlService::generateUrl('hub', 'utilisateurs/profil', ['id' => $utilisateur->getId()]) ?>"
                   class="has-text-weight-bold is-flex is-justify-content-center is-align-items-center"
                   style="color: #202733; flex: 1; padding-right: 42px;"
                   title="Voir le profil de l'utilisateur">
                    <span><?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom(), ENT_QUOTES, 'UTF-8') ?></span>
                    <?= UI::icon('fas fa-id-card fa-xs', 'has-text-info is-small ml-1') ?>
                </a>
            </div>

            <p class="is-size-7 text-secondary-custom mb-0">
                #<?= htmlspecialchars((string) $utilisateur->getId(), ENT_QUOTES, 'UTF-8') ?>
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
                $utilisateur->getNumeroTelephone() !== null ? (string) $utilisateur->getNumeroTelephone() : null,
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
                $utilisateur->getTempInactivite() !== null ? (string) $utilisateur->getTempInactivite() : null,
                'text-secondary-custom is-justify-content-center mb-0',
                'Jamais Connecté'
            ) ?>
        </td>

        <td class="is-vcentered has-text-centered nowrap-cell">
            <?= $view->render('composants/row_action', ['actionMenuConfig' => $actionMenuConfig]) ?>
            <?= $view->render('composants/confirm_dialog', ['dialogConfig' => $dialogConfig]) ?>
        </td>
    </tr>
    <?php
    return (string) ob_get_clean();
};

$view->share('pagination', $pagination);


echo $view->render('utilisateur/liste', [
    'espaceLabel' => 'ESPACE ADMINISTRATION',
    'titrePage' => 'Gestion des utilisateurs',
    'titreListe' => 'Utilisateurs enregistrés',
    'colCount' => 5,
    'extraButtons' => $extraButtons,
    'filterConfig' => $filterConfig,
    'criteriaBarConfig' => $criteriaBarConfig,
    'tableHeaderConfig' => $tableHeaderConfig,
    'utilisateurs' => $utilisateurs,
    'totalUtilisateurs' => $totalUtilisateurs,
    'renderRow' => $renderRow,
]);