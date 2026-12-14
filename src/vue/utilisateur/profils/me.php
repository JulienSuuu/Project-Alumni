<?php

use WebApp\HTML\UiHelper as UI;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Services\UrlService;

/**
 * @var \WebApp\HTML\View $view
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
if(!$profil->hasRole(Role::AdminSystem)) {
    if (!$profil->getToArchive()) {
        $actions .= UI::buttonLink(
            "Archiver mon profil",
            UrlService::generateUrl("hub", "utilisateur/archivage", ['id' => $profil->id]),
            color: 'is-light is-small',
            faIcon: 'fa fa-archive'
        );
    } else {
        $actions .= UI::buttonLink(
            "Desarchiver mon profil",
            UrlService::generateUrl("hub", "utilisateur/desarchivage", ['id' => $profil->id]),
            color: 'is-light is-small',
            faIcon: 'fa fa-archive'
        );
    }
}

echo $view->render($intermediaire, [
        'profil' => $profil,
        'actions' => $actions
]);

