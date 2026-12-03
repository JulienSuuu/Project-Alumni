<?php

use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Services\UrlService;

/**
 * @var Utilisateur $profil
 * @var string $titre
 * @var View $view
 * @var string $intermediaire
 */
$estSuspendu = $profil->hasEtat(EtatUtilisateur::SUSPENDU);

$returnButton = Session::getInstance()->popOrNullButtonReturn();

$actionsHtml = UI::buttonLink(
        label: $returnButton->title ?? '',
        url: $returnButton->buildUrl(),
        color: 'is-primary is-light is-small',
        faIcon: 'fas fa-arrow-left'
);

$actionsHtml .= UI::buttonLink(
      'Modifier le profil',
        UrlService::generateUrl("hub", "utilisateur/profil/modifier", ['id' => $profil->id]),
        color: 'is-light is-small',
        faIcon: 'fas fa-edit'
);

echo $view->render($intermediaire, [
        'profil' => $profil,
        'actions' => $actionsHtml
]);