<?php
/**
 * @var CandidatureDTO $candidature
 */

use WebApp\Modele\DataObject\CandidatureDTO;
use WebApp\Services\UrlService;
?>



<div class="box has-text-centered mt-6">
    <span class="icon has-text-success is-large mb-4">
        <i class="fas fa-check-circle fa-3x"></i>
    </span>
    <h1 class="title">Candidature envoyée !</h1>
    <p class="subtitle mt-3">Votre candidature spontanée a bien été prise en compte. Elle est actuellement en attente de validation par le département.</p>
    <a href="<?=UrlService::generateUrl("authentification", "connexion")?>" class="button is-primary mt-5">Retour à la page de connexion</a>
</div>