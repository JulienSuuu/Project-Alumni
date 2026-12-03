<?php

use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Services\UrlService;
use \WebApp\Services\UtilisateurService;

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

if(!$profil->getToArchive()) {
    $actions .= UI::buttonLink(
        "Archiver mon profil",
        UrlService::generateUrl("hub", "utilisateur/profil/archiver", ['id' => $profil->id]),
        color: 'is-light is-small',
        faIcon: 'fa fa-archive'
    );
}

echo $view->render($intermediaire, [
        'profil' => $profil,
        'actions' => $actions
]);

