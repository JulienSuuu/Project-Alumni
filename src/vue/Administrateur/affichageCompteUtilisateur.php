<?php

use WebApp\HTML\UiHelper as UI;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Services\UrlService;

/**
 * @var Utilisateur $profil
 * @var string $titre
 * @var \WebApp\HTML\View $view
 *
 */
$estSuspendu = $profil->hasEtat(EtatUtilisateur::SUSPENDU);


$actionsHtml = UI::buttonLink(
        label: "Retour à la liste",
        url: UrlService::generateUrl("admin", "utilisateurs"),
        color: 'is-primary is-light is-small',
        faIcon: 'fas fa-arrow-left'
);

$actionsHtml .= UI::buttonLink(
      'Modifier le profil',
        UrlService::generateUrl("hub", "utilisateur/profil/modifier", ['id' => $profil->id]),
        color: 'is-light is-small',
        faIcon: 'fas fa-edit'
);

echo $view->render("utilisateur/profils/profil.php", [
        'profil' => $profil,
        'actions' => $actionsHtml
]);