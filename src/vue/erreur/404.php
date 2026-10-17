<?php
/**
 * @var string $titre,
<?php
/**
 * @var string $titre
 * @var string $message
 * @var array|null $redirection
 */

use WebApp\Services\UrlService;

$controleurRedirection = $redirection["controleur"] ?? "hub";
$actionRedirection = $redirection["action"] ?? "index";

$urlRetour = UrlService::generateUrl($controleurRedirection, $actionRedirection);
?>

<section class="section">
    <div class="hero is-medium">
        <div class="hero-body has-text-centered">
            <p class="title is-1 has-text-grey-lighter" style="font-size: 6rem; font-weight: bold;">404</p>
            <h1 class="title is-3"><?= htmlspecialchars($titre ?? 'Page introuvable') ?></h1>
            <p class="subtitle is-6 mb-5"><?= htmlspecialchars($message ?? 'La page que vous recherchez n\'existe pas ou a été déplacée.') ?></p>
            <div>
                <a href="<?= htmlspecialchars($urlRetour) ?>" class="button is-primary is-medium">
                    <span class="icon">
                        <i class="fas fa-home"></i>
                    </span>
                    <span>Retour</span>
                </a>
            </div>
        </div>
    </div>
</section>