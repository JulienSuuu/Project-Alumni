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

$isAdmin = ($role === Role::AdminSystem)
        || ($role === Role::AdminSystem->value);

$canListUser = $isAdmin || $role === Role::Departement || $role === Role::PREA;

$canReviewCandidatures = $isAdmin
        || ($role === Role::Departement)
        || ($role === Role::Departement->value)
        || ($role === Role::PREA)
        || ($role === Role::PREA->value);

$labelList = match ($role) {
    Role::Departement => 'Annuaire des alumnis',
    default => 'Annuaire des utilisateurs'
};

$emailUtilisateur = $sessionUser['mail'] ?? '';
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
</head>
<body>
<header>
    <nav class="navbar navbar-charte" role="navigation" aria-label="main navigation">
        <div class="container is-max-desktop">
            <div class="navbar-brand">
                <a class="navbar-item is-size-5 brand-title" href="<?= UrlService::generateUrl("hub", "index") ?>">
                    <span class="icon mr-2 brand-icon"><i class="fas fa-graduation-cap"></i></span>
                    <span>Alumni IUT</span>
                </a>
                <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navbarHubMenu">
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                </a>
            </div>
            <div id="navbarHubMenu" class="navbar-menu">
                <div class="navbar-start">
                    <a class="navbar-item" href="<?= UrlService::generateUrl("hub", "index") ?>">
                        <span class="icon mr-1 has-text-primary"><i class="fas fa-home"></i></span>
                        <span>Accueil</span>
                    </a>
                    <a class="navbar-item" href="<?= UrlService::generateUrl("hub", "evenements") ?>">
                        <span class="icon mr-1 has-text-primary"><i class="fas fa-calendar-alt"></i></span>
                        <span>Événements</span>
                    </a>
                    <?php if ($canReviewCandidatures): ?>
                        <a class="navbar-item" href="<?= UrlService::generateUrl("revision", "candidatures") ?>">
                            <span class="icon mr-1 has-text-primary"><i class="fas fa-folder-open"></i></span>
                            <span>Candidatures</span>
                        </a>
                    <?php endif; ?>
                    <?php if ($canListUser): ?>
                        <a class="navbar-item" href="<?= UrlService::generateUrl("hub", "utilisateurs") ?>">
                            <span class="icon mr-1 has-text-primary"><i class="fas fa-users"></i></span>
                            <span><?= $labelList ?></span>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="navbar-end">
                    <div class="navbar-item">
                        <span class="tag is-light is-rounded" style="border: 1px solid #E5E7EB; color: #536173;">
                            <span class="icon mr-1 has-text-primary"><i class="fas fa-user"></i></span>
                            <?= htmlspecialchars($emailUtilisateur, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    <div class="navbar-item">
                        <div class="buttons">
                            <a class="button is-small is-light" href="<?= UrlService::generateUrl("hub", "me") ?>" style="border: 1px solid #E5E7EB;">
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
    <div class="container is-max-desktop">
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
                const $target = document.getElementById(target);
                el.classList.toggle('is-active');
                if ($target) {
                    $target.classList.toggle('is-active');
                }
            });
        });
    });
</script>
<?= $view->renderScripts() ?>
</body>
</html>