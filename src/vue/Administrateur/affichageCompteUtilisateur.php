<?php

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Services\UrlService;
use WebApp\Services\UiHelper as UI;

/**
 * @var Utilisateur $profil
 * @var string $titre
 * @var \WebApp\Services\View $view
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