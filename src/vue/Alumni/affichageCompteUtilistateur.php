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

$returnButton = Session::getInstance()->popOrNullButtonReturn();

$actionsHtml = UI::buttonLink(
    label: $returnButton->title ?? '',
    url: $returnButton->buildUrl(),
    color: 'is-primary is-light is-small',
    faIcon: 'fas fa-arrow-left'
);

echo $view->render($intermediaire, [
    'profil' => $profil,
    'actions' => $actionsHtml
]);
