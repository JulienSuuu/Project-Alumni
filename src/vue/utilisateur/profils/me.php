<?php

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Services\UrlService;
use WebApp\Services\UiHelper as UI;

/**
 * @var \WebApp\Services\View $view
 * @var Utilisateur $profil
 * @var string $titre
 */


$actions = UI::buttonLink(
        'Retour au hub',
        UrlService::generateUrl("hub", "index"),
        color: "is-primary is-light is-small",
        faIcon: "fa fa-arrow-left"
);
$actions.= UI::buttonLink(
            'Modifier mon profil',
                UrlService::generateUrl("hub", "utilisateur/profil/modifier", ["id" => $profil->getId()]),
                color: "is-light is-small",
                faIcon: "fa fa-edit"
        );

echo $view->render('utilisateur/profils/profil.php', [
        'profil' => $profil,
        'actions' => $actions
]);

