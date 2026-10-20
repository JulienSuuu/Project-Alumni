<?php
/**
 * @var string $titre
 */
?>
<div class="button is-danger"> <a class="has-text-danger-light" href="<?= \WebApp\Services\UrlService::generateUrl("authentification", "deconnexion")?>">Se Déconnecter</a></div>
<div class="button is-info"><a href="<?= \WebApp\Services\UrlService::generateUrl("hub", "me")?>" >Mon profil</a> </div>