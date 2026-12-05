<?php

use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Services\UrlService;

/**
 * @var View $view
 * @var Utilisateur $profil
 * @var string $titre
 * @var string $intermediaire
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

echo $view->render($intermediaire, [
        'profil' => $profil,
        'actions' => $actions
]);

