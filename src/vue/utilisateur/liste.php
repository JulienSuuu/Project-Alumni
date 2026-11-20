<?php

use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Services\UrlService;

/**
 * @var UtilisateurData[] $utilisateurs
 */
if (empty($utilisateurs)) {
    $utilisateurs = [];
}

$pageActuelle = $pageActuelle ?? max(1, (int)($_GET['page'] ?? 1));
$parPage = $parPage ?? (int)($_GET['parPage'] ?? 10);
$totalUtilisateurs = $totalUtilisateurs ?? count($utilisateurs);
$totalPages = $totalPages ?? max(1, (int)ceil($totalUtilisateurs / max(1, $parPage)));
$recherche = $recherche ?? trim($_GET['recherche'] ?? '');
$filtreRole = $filtreRole ?? ($_GET['role'] ?? '');
?>

<style>
    .button.is-warning {
        background-color: var(--color-cyan, #0089BF) !important;
        border-color: transparent !important;
        color: #FFFFFF !important;
        font-weight: 600;
    }
    .button.is-warning:hover {
        background-color: #006F9B !important;
        color: #FFFFFF !important;
    }
    .button.is-dark {
        background-color: var(--color-text-muted, #536173) !important;
        border-color: transparent !important;
        color: #FFFFFF !important;
        font-weight: 600;
    }
    .button.is-dark:hover {
        background-color: #3E4C5E !important;
        color: #FFFFFF !important;
    }
    .table-header-custom th {
        background-color: #F9FAFB;
        color: var(--color-text-muted);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 1px solid var(--color-border);
        white-space: nowrap;
        vertical-align: middle;
        padding: 0.75rem 0.5rem;
    }
    .table tbody td {
        padding: 0.85rem 0.5rem;
    }
    .sort-arrows {
        font-size: 0.65rem;
        color: var(--color-text-muted);
        margin-left: 4px;
        vertical-align: middle;
    }
    .text-secondary-custom {
        color: var(--color-text-muted);
    }
    .nowrap-cell {
        white-space: nowrap;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .actions-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    dialog.user-modal {
        border: none;
        border-radius: var(--radius-card);
        padding: 0;
        max-width: 500px;
        width: 92%;
        margin: auto;
        white-space: normal;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
    }
    dialog.user-modal::backdrop {
        background: rgba(32, 39, 51, 0.45);
    }
</style>

<div class="container">
    <span class="tag is-info is-light has-text-weight-bold mb-2">ESPACE ADMINISTRATION</span>
    <div class="is-flex is-justify-content-space-between is-align-items-center mb-5">
        <h1 class="title is-3 mb-0" style="color: #202733;">Gestion des utilisateurs</h1>
        <div class="is-flex" style="gap: 10px;">
            <a href="<?= UrlService::generateUrl("admin", "utilisateurs/creation") ?>" class="button btn-primary-custom has-text-weight-semibold">
                <span class="icon is-small"><i class="fas fa-user-plus"></i></span>
                <span>Nouvel utilisateur</span>
            </a>
            <a href="<?= UrlService::generateUrl("hub", "index") ?>" class="button is-white" style="border: 1px solid #D1D5DB; color: #202733;">
                <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
                <span>Tableau de bord</span>
            </a>
        </div>
    </div>

    <div class="surface-card p-4 mb-4">
        <?php require __DIR__ . "/../flash.php" ?>
        <form action="<?= UrlService::generateUrl("admin", "utilisateurs") ?>" method="GET">
            <?php if (!UrlService::canAccessWithUri()): ?>
                <input type="hidden" name="controlleur" value="admin">
                <input type="hidden" name="action" value="utilisateurs">
            <?php endif; ?>
            <input type="hidden" name="parPage" value="<?= htmlspecialchars((string)$parPage, ENT_QUOTES, 'UTF-8') ?>">

            <div class="columns is-variable is-2 is-vcentered">
                <div class="column is-7">
                    <div class="control has-icons-left">
                        <input class="input" type="text" name="recherche"
                               aria-label="Rechercher par nom, prénom, email"
                               placeholder="Rechercher par nom, prénom, email..."
                               value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">
                        <span class="icon is-small is-left">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                </div>
                <div class="column is-3">
                    <div class="select is-fullwidth">
                        <select name="role" aria-label="Filtrer par rôle">
                            <option value="">Tous les rôles</option>
                            <option value="AdminSystem" <?= $filtreRole === 'Admin' ? 'selected' : '' ?>>Administrateur</option>
                            <option value="Alumni" <?= $filtreRole === 'Alumni' ? 'selected' : '' ?>>Alumni</option>
                            <option value="Departement" <?= $filtreRole === 'Departement' ? 'selected' : '' ?>>Département</option>
                            <option value="PREA" <?= $filtreRole === 'PREA' ? 'selected' : '' ?>>Préa</option>
                        </select>
                    </div>
                </div>
                <div class="column is-2">
                    <button type="submit" class="button btn-primary-custom is-fullwidth has-text-weight-semibold">
                        Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="surface-card">
        <div class="p-4 is-flex is-justify-content-space-between is-align-items-center" style="border-bottom: 1px solid #E5E7EB;">
            <h2 class="title is-6 mb-0" style="color: #202733;">
                Utilisateurs enregistrés (<?= htmlspecialchars((string)$totalUtilisateurs, ENT_QUOTES, 'UTF-8') ?>)
            </h2>
            <span class="is-size-7 text-secondary-custom">
                Page <?= htmlspecialchars((string)$pageActuelle, ENT_QUOTES, 'UTF-8') ?> sur <?= htmlspecialchars((string)$totalPages, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <div class="table-container mb-0">
            <table class="table is-fullwidth is-hoverable mb-0">
                <thead class="table-header-custom">
                <tr>
                    <th class="has-text-centered">UTILISATEUR <span class="sort-arrows">▲▼</span></th>
                    <th class="has-text-centered">EMAIL & CONTACT</th>
                    <th class="has-text-centered">RÔLE <span class="sort-arrows">▲▼</span></th>
                    <th class="has-text-centered">ÉTAT DU COMPTE</th>
                    <th class="has-text-centered">ACTIONS</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($utilisateurs)): ?>
                    <tr>
                        <td colspan="5" class="has-text-centered py-6 text-secondary-custom">
                            Aucun utilisateur ne correspond à vos critères.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($utilisateurs as $utilisateur): ?>
                        <?php
                        $modalDeleteId = "modalDeleteUser" . $utilisateur->getId();
                        $roleName = $utilisateur->getRole()->name;

                        $roleConfig = match (strtoupper($roleName)) {
                            'ADMINSYSTEM' => ['bg' => '#FDE8E8', 'text' => '#9B1C1C', 'label' => 'ADMINISTRATEUR'],
                            'DEPARTEMENT' => ['bg' => '#E1EFFE', 'text' => '#1E429F', 'label' => 'DÉPARTEMENT'],
                            'PREA' => ['bg' => '#EDF2F7', 'text' => '#2D3748', 'label' => 'PREA'],
                            default => ['bg' => '#DEF7EC', 'text' => '#03543F', 'label' => 'ALUMNI']
                        };
                        ?>
                        <tr>
                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <a href="<?= UrlService::generateUrl("hub", "utilisateurs/profil", ["id" => $utilisateur->getId()]) ?>"
                                   class="has-text-weight-bold is-inline-flex is-align-items-center"
                                   style="color: #202733;"
                                   title="Voir le profil de l'utilisateur">
                                    <span><?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom(), ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="icon is-small ml-1" style="color: #3182CE;">
                                        <i class="fas fa-id-card fa-xs"></i>
                                    </span>
                                </a>
                                <p class="is-size-7 text-secondary-custom">
                                    #<?= htmlspecialchars((string)$utilisateur->getId(), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </td>

                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <p class="is-size-7">
                                    <a href="mailto:<?= htmlspecialchars($utilisateur->getEmail(), ENT_QUOTES, 'UTF-8') ?>"
                                       style="color: #3182CE; text-decoration: underline;">
                                        <?= htmlspecialchars($utilisateur->getEmail(), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                    <?php if ($utilisateur->isValidated()): ?>
                                        <span class="icon is-small has-text-success ml-1" title="Email vérifié">
                                            <i class="fas fa-check"></i>
                                        </span>
                                    <?php else: ?>
                                        <span class="icon is-small has-text-danger ml-1" title="Email non vérifié">
                                            <i class="fas fa-xmark"></i>
                                        </span>
                                    <?php endif; ?>
                                </p>
                                <p class="is-size-7 text-secondary-custom mt-1">
                                    Tél : <?= $utilisateur->getNumeroTelephone() !== null ? htmlspecialchars((string)$utilisateur->getNumeroTelephone(), ENT_QUOTES, 'UTF-8') : 'Non renseigné' ?>
                                </p>
                            </td>

                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <span class="tag is-rounded has-text-weight-bold"
                                      style="background-color: <?= $roleConfig['bg'] ?>; color: <?= $roleConfig['text'] ?>;">
                                    <?= $roleConfig['label'] ?>
                                </span>
                            </td>

                            <?php
                            $etat = $utilisateur->getEtat();
                            $estSuspendu = $etat === \WebApp\Modele\DataObject\enum\EtatUtilisateur::SUSPENDU;
                            $etatConfig = match ($etat?->name) {
                                'ACTIF' => ['bg' => '#DEF7EC', 'text' => '#03543F', 'label' => 'ACTIF'],
                                'SUSPENDU' => ['bg' => '#FEF3C7', 'text' => '#92400E', 'label' => 'SUSPENDU'],
                                'INVITE' => ['bg' => '#E1EFFE', 'text' => '#1E429F', 'label' => 'INVITÉ'],
                                'ARCHIVE' => ['bg' => '#FDE8E8', 'text' => '#9B1C1C', 'label' => 'ARCHIVÉ'],
                                default => ['bg' => '#F3F4F6', 'text' => '#4B5563', 'label' => 'INCONNU']
                            };
                            ?>
                            <td class="is-vcentered has-text-centered nowrap-cell">
                            <span class="tag is-rounded has-text-weight-bold mb-1" style="background-color: <?= $etatConfig['bg'] ?>; color: <?= $etatConfig['text'] ?>;">
                            <?= $etatConfig['label'] ?>
                            </span>
                                <p class="is-size-7 text-secondary-custom mt-1">
                                    Inactivité : <?= htmlspecialchars((string)$utilisateur->getTempInactivite(), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </td>

                            <td class="is-vcentered has-text-centered nowrap-cell">
                                <div class="actions-wrapper">
                                    <?php if ($etat !== \WebApp\Modele\DataObject\enum\EtatUtilisateur::INVITE && $etat !== \WebApp\Modele\DataObject\enum\EtatUtilisateur::ARCHIVE ): ?>
                                        <?php if ($estSuspendu): ?>
                                            <a href="<?= UrlService::generateUrl("administrateur", "utilisateur/reactiver", ["id" => $utilisateur->getId()]) ?>"
                                               class="button is-small is-success has-text-weight-semibold"
                                               title="Réactiver le compte">
                                                <span>Réactiver</span>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= UrlService::generateUrl("administrateur", "utilisateur/suspendre", ["id" => $utilisateur->getId()]) ?>"
                                               class="button is-small is-warning has-text-weight-semibold"
                                               title="Suspendre le compte">
                                                <span>Suspendre</span>
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <?php if ($etat !== \WebApp\Modele\DataObject\enum\EtatUtilisateur::ARCHIVE): ?>
                                        <a href="<?= UrlService::generateUrl("administrateur", "utilisateur/archiver", ["id" => $utilisateur->getId()]) ?>"
                                           class="button is-small is-dark has-text-weight-semibold"
                                           title="Archiver le compte">
                                            <span>Archiver</span>
                                        </a>
                                    <?php endif; ?>
                                    <button type="button" class="button is-small btn-danger-custom has-text-weight-semibold"
                                            title="Supprimer l'utilisateur"
                                            onclick="document.getElementById('<?= $modalDeleteId ?>').showModal()">
                                        <span class="icon is-small"><i class="fas fa-trash-alt"></i></span>
                                        <span>Supprimer</span>
                                    </button>
                                </div>

                                <dialog id="<?= $modalDeleteId ?>" class="user-modal has-text-left">
                                    <div class="p-4 is-flex is-justify-content-space-between is-align-items-center" style="border-bottom: 1px solid #E5E7EB; background-color: #F9FAFB;">
                                        <h3 class="title is-5 mb-0" style="color: #202733;">Confirmer la suppression</h3>
                                        <button type="button" class="delete" onclick="document.getElementById('<?= $modalDeleteId ?>').close()"></button>
                                    </div>

                                    <div class="p-5">
                                        <p class="mb-3">Êtes-vous sûr de vouloir supprimer définitivement le compte de :</p>
                                        <p class="has-text-weight-bold mb-4" style="color: #202733; font-size: 1.05rem;">
                                            <?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom(), ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($utilisateur->getEmail(), ENT_QUOTES, 'UTF-8') ?>) ?
                                        </p>
                                        <div class="notification is-danger is-light is-size-7 mb-0">
                                            <i class="fas fa-exclamation-triangle mr-1"></i> Cette action est irréversible et enverra un e-mail de notification à l'utilisateur concerné.
                                        </div>
                                    </div>

                                    <div class="p-4 is-flex is-justify-content-flex-end is-align-items-center" style="border-top: 1px solid #E5E7EB; background-color: #F9FAFB; gap: 8px;">
                                        <form action="<?= UrlService::generateUrl("admin", "utilisateurs/suppression") ?>" method="POST">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$utilisateur->getId(), ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="button is-small btn-danger-custom has-text-weight-semibold">
                                                Oui, supprimer
                                            </button>
                                        </form>
                                        <button type="button" class="button is-small is-light" onclick="document.getElementById('<?= $modalDeleteId ?>').close()">
                                            Annuler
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
            <form action="<?= UrlService::generateUrl("admin", "utilisateurs") ?>" method="GET" class="is-flex is-align-items-center">
                <?php if (!UrlService::canAccessWithUri()): ?>
                    <input type="hidden" name="controlleur" value="admin">
                    <input type="hidden" name="action" value="utilisateurs">
                <?php endif; ?>
                <input type="hidden" name="recherche" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="role" value="<?= htmlspecialchars($filtreRole, ENT_QUOTES, 'UTF-8') ?>">

                <span class="is-size-7 text-secondary-custom mr-2">Afficher par page :</span>
                <div class="select is-small">
                    <select name="parPage" aria-label="Nombre d'utilisateurs par page" onchange="this.form.submit()">

                    <option value="10" <?= $parPage === 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= $parPage === 25 ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= $parPage === 50 ? 'selected' : '' ?>>50</option>
                    </select>
                </div>
            </form>

            <form action="<?= UrlService::generateUrl("admin", "utilisateurs") ?>" method="GET" class="is-flex is-align-items-center">
                <?php if (!UrlService::canAccessWithUri()): ?>
                    <input type="hidden" name="controlleur" value="admin">
                    <input type="hidden" name="action" value="utilisateurs">
                <?php endif; ?>
                <input type="hidden" name="recherche" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="role" value="<?= htmlspecialchars($filtreRole, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="parPage" value="<?= htmlspecialchars((string)$parPage, ENT_QUOTES, 'UTF-8') ?>">

                <a href="<?= UrlService::generateUrl("admin", "utilisateurs", ["page" => max(1, $pageActuelle - 1), "parPage" => $parPage, "recherche" => $recherche, "role" => $filtreRole]) ?>"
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

                <a href="<?= UrlService::generateUrl("admin", "utilisateurs", ["page" => min($totalPages, $pageActuelle + 1), "parPage" => $parPage, "recherche" => $recherche, "role" => $filtreRole]) ?>"
                   class="button is-small is-white" <?= $pageActuelle >= $totalPages ? 'disabled' : '' ?>>
                    Suivant ►
                </a>
            </form>
        </div>
    </div>
</div>