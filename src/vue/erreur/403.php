<?php
/**
 * @var string $titre
 * @var string $message
 * @var array|null $redirection
 */

use WebApp\Services\UrlService;

$controleurRedirection = $redirection["controleur"] ?? "hub";
$actionRedirection = $redirection["action"] ?? "index";
$params = $redirection["params"] ?? [];

$urlRetour = UrlService::generateUrl($controleurRedirection, $actionRedirection, $params);
?>

<section class="section">
    <div class="hero is-medium">
        <div class="hero-body has-text-centered">
            <p class="title is-1 has-text-danger-light" style="font-size: 6rem; font-weight: bold;">403</p>
            <h1 class="title is-3"><?= htmlspecialchars($titre ?? 'Accès refusé') ?></h1>
            <p class="subtitle is-6 mb-5"><?= htmlspecialchars($message ?? 'Vous n\'avez pas les autorisations nécessaires pour accéder à cette ressource.') ?></p>
            <div class="buttons is-centered">
                <a href="<?= htmlspecialchars($urlRetour) ?>" class="button is-primary is-medium">
                    <span class="icon">
                        <i class="fas fa-home"></i>
                    </span>
                    <span>Retour</span>
                </a>
                <a href="<?= UrlService::generateUrl("authentification", "deconnexion") ?>" class="button is-light is-medium">
                    <span class="icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </span>
                    <span>Changer de compte</span>
                </a>
            </div>
        </div>
    </div>
</section>