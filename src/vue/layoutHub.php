<?php

use WebApp\Modele\DataObject\enum\Role;
use WebApp\Services\UrlService;

/**
 * @var string $cheminCorpsVue
 * @var string|null $titre
 */

// On récupère le rôle en session de façon sécurisée
$sessionUser = $_SESSION['utilisateur'] ?? null;
$role = $sessionUser['role'] ?? null;

// Vérification simple : est-ce que l'utilisateur est Admin Système ?
$isAdmin = ($role === Role::AdminSystem)
        || ($role instanceof Role && $role === Role::AdminSystem)
        || ($role === Role::AdminSystem->value);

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
    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }
        main.main-content {
            flex: 1 0 auto;
        }
    </style>
</head>
<body>

<header>
    <nav class="navbar is-primary" role="navigation" aria-label="main navigation">
        <div class="container">
            <div class="navbar-brand">
                <a class="navbar-item has-text-weight-bold is-size-5" href="<?= UrlService::generateUrl("hub", "index") ?>">
                    <span class="icon mr-2"><i class="fas fa-graduation-cap"></i></span>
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
                        <span class="icon mr-1"><i class="fas fa-home"></i></span>
                        <span>Accueil</span>
                    </a>

                    <!-- Visible uniquement pour l'Administrateur Système -->
                    <?php if ($isAdmin): ?>
                        <a class="navbar-item" href="<?= UrlService::generateUrl("hub", "utilisateurs") ?>">
                            <span class="icon mr-1"><i class="fas fa-users"></i></span>
                            <span>Annuaire des utilisateurs</span>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="navbar-end">
                    <div class="navbar-item">
                        <span class="tag is-primary-dark is-rounded">
                            <span class="icon mr-1"><i class="fas fa-user"></i></span>
                            <?= htmlspecialchars($emailUtilisateur, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>

                    <div class="navbar-item">
                        <div class="buttons">
                            <a class="button is-white is-outlined" href="<?= UrlService::generateUrl("hub", "me") ?>">
                                <span class="icon"><i class="fas fa-id-badge"></i></span>
                                <span>Mon profil</span>
                            </a>
                            <a class="button is-danger is-light" href="<?= UrlService::generateUrl("authentification", "deconnexion") ?>">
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
        <?php require __DIR__ . "/{$cheminCorpsVue}"; ?>
    </div>
</main>

<footer class="footer py-5 mt-auto has-background-white-ter">
    <div class="content has-text-centered is-size-7 has-text-grey">
        <p>
            <strong>Plateforme Alumni</strong> — IUT de Montpellier-Sète &copy; <?= date('Y') ?><br>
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

</body>
</html>