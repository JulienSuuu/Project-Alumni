<?php
/**
 * @var View $view
 * @var Utilisateur $profil
 * @var string $intermediaire
 */

use WebApp\HTML\View;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\HTML\UiHelper as UI;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Services\UrlService;

$returnButton = Session::getInstance()->popOrNullButtonReturn();

$actionsHtml = UI::buttonLink(
    label: $returnButton->title ?? '',
    url: $returnButton->buildUrl(),
    color: 'is-primary is-light is-small',
    faIcon: 'fas fa-arrow-left'
);

if($profil->hasRole(Role::Alumni)) {
    $actionsHtml .= UI::buttonLink(
        label: 'Modifier le profil',
        url: UrlService::generateUrl("hub", "utilisateur/profil/modifier", ['id' => $profil->id]),
        color: 'is-light is-small',
        faIcon: 'fas fa-edit'
    );
}

echo $view->render($intermediaire, [
    'profil' => $profil,
    'actions' => $actionsHtml
]);
