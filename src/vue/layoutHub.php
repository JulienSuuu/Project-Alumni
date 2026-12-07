<?php
/**
 * @var string $cheminCorpsVue
 * @var string $contenuCorps
 * @var string|null $titre
 * @var View $view
 */

use WebApp\HTML\View;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Services\UrlService;

$sessionUser = $_SESSION['utilisateur'] ?? null;
$role = $sessionUser['role'] ?? null;
$roleValue = $role instanceof Role ? $role->value : $role;

$isAdmin = ($roleValue === Role::AdminSystem->value);
$isDepartement = ($roleValue === Role::Departement->value);
$isPrea = ($roleValue === Role::PREA->value);

$canListUser = $isAdmin || $isDepartement || $isPrea;
$canReviewCandidatures = $isAdmin || $isDepartement || $isPrea;

$labelList = $isDepartement
        ? 'Annuaire des alumnis'
        : 'Annuaire des utilisateurs';

$currentController = (string) ($_GET['controlleur'] ?? $_GET['controleur'] ?? '');
$currentAction = (string) ($_GET['action'] ?? '');

$isNavActive = static function (string $controller, string $action) use ($currentController, $currentAction): bool {
    return $currentController === $controller && $currentAction === $action;
};
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'Hub Alumni - IUT Montpellier', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/charte.css">
    <?php foreach ($view->getStyles() as $cssPath): ?>
        <link rel="stylesheet" href="/css/<?= htmlspecialchars($cssPath, ENT_QUOTES, 'UTF-8') ?>">
    <?php endforeach; ?>
    <style>
        .navbar-charte .navbar-brand .navbar-item:first-child {
            padding-left: 0;
        }

        .navbar-charte .navbar-start .navbar-item.is-nav-underlined,
        .navbar-charte .navbar-start .navbar-item.is-nav-underlined:focus,
        .navbar-charte .navbar-start .navbar-item.is-nav-underlined:hover {
            background-color: transparent;
            box-shadow: inset 0 -2px 0 currentColor;
            font-weight: 600;
        }

        .navbar-end .button.is-nav-underlined {
            text-decoration: underline;
            text-underline-offset: 4px;
        }
    </style>
</head>
<body>
<header>
    <nav class="navbar navbar-charte px-4" role="navigation" aria-label="navigation principale">
        <div class="container is-fluid px-0" style="max-width: 100%;">
            <div class="navbar-brand">
                <a class="navbar-item is-size-5 brand-title" href="<?= UrlService::generateUrl("hub", "index") ?>">
                    <span class="icon mr-2 brand-icon"><i class="fas fa-graduation-cap"></i></span>
                    <span>Alumni IUT</span>
                </a>
                <button type="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navbarHubMenu">
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div id="navbarHubMenu" class="navbar-menu">
                <div class="navbar-start">
                    <?php $homeActive = $isNavActive('hub', 'index'); ?>
                    <a
                            class="navbar-item<?= $homeActive ? ' is-nav-underlined' : '' ?>"
                            href="<?= UrlService::generateUrl("hub", "index") ?>"
                            <?= $homeActive ? 'aria-current="page"' : '' ?>
                    >
                        <span class="icon mr-1 has-text-primary"><i class="fas fa-home"></i></span>
                        <span>Accueil</span>
                    </a>

                    <?php $eventsActive = $isNavActive('hub', 'evenements'); ?>
                    <a
                            class="navbar-item<?= $eventsActive ? ' is-nav-underlined' : '' ?>"
                            href="<?= UrlService::generateUrl("hub", "evenements") ?>"
                            <?= $eventsActive ? 'aria-current="page"' : '' ?>
                    >
                        <span class="icon mr-1 has-text-primary"><i class="fas fa-calendar-alt"></i></span>
                        <span>Événements</span>
                    </a>

                    <?php if ($canReviewCandidatures): ?>
                        <?php $candidaturesActive = $isNavActive('revision', 'candidatures'); ?>
                        <a
                                class="navbar-item<?= $candidaturesActive ? ' is-nav-underlined' : '' ?>"
                                href="<?= UrlService::generateUrl("revision", "candidatures") ?>"
                                <?= $candidaturesActive ? 'aria-current="page"' : '' ?>
                        >
                            <span class="icon mr-1 has-text-primary"><i class="fas fa-folder-open"></i></span>
                            <span>Candidatures</span>
                        </a>
                    <?php endif; ?>

                    <?php if ($canListUser): ?>
                        <?php $usersActive = $isNavActive('hub', 'utilisateurs'); ?>
                        <a
                                class="navbar-item<?= $usersActive ? ' is-nav-underlined' : '' ?>"
                                href="<?= UrlService::generateUrl("hub", "utilisateurs") ?>"
                                <?= $usersActive ? 'aria-current="page"' : '' ?>
                        >
                            <span class="icon mr-1 has-text-primary"><i class="fas fa-users"></i></span>
                            <span><?= htmlspecialchars($labelList, ENT_QUOTES, 'UTF-8') ?></span>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="navbar-end">
                    <div class="navbar-item">
                        <div class="buttons is-align-items-center" style="gap: 10px;">
                            <?php $meActive = $isNavActive('hub', 'me'); ?>
                            <a class="button is-small is-light<?= $meActive ? ' is-nav-underlined' : '' ?>"
                               href="<?= UrlService::generateUrl("hub", "me") ?>"
                               style="border: 1px solid #E5E7EB;"
                                    <?= $meActive ? 'aria-current="page"' : '' ?>>
                                <span class="icon"><i class="fas fa-id-badge"></i></span>
                                <span>Mon profil</span>
                            </a>
                            <a class="button is-small is-danger" href="<?= UrlService::generateUrl("authentification", "deconnexion") ?>">
                                <span class="icon"><i class="fas fa-sign-out-alt"></i></span>
                                <span>Déconnexion</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
<main class="main-content section">
    <div class="container is-fluid" style="max-width: 100%;">
        <?php require __DIR__ . "/flash.php"; ?>
        <?= $contenuCorps ?>
    </div>
</main>
<footer class="footer footer-charte py-5 mt-auto">
    <div class="content has-text-centered is-size-7">
        <p>
            <strong style="color: #202733;">Plateforme Alumni</strong> — IUT de Montpellier-Sète &copy; <?= date('Y') ?><br>
            Réalisé en BUT Informatique (SAÉ 3.A).
        </p>
    </div>
</footer>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navbarBurgers = Array.prototype.slice.call(document.querySelectorAll('.navbar-burger'), 0);
        navbarBurgers.forEach(el => {
            el.addEventListener('click', () => {
                const target = el.dataset.target;
                const $target = target ? document.getElementById(target) : null;
                const isNowActive = !el.classList.contains('is-active');
                el.classList.toggle('is-active', isNowActive);
                el.setAttribute('aria-expanded', isNowActive ? 'true' : 'false');
                if ($target) {
                    $target.classList.toggle('is-active', isNowActive);
                }
            });
        });
    });
</script>
<?= $view->renderScripts() ?>
</body>
</html>