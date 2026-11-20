<?php
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Services\UrlService;
use WebApp\Services\UiHelper as UI;
use WebApp\Services\View;

/**
* @var \WebApp\Services\View $view
* @var \WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm $form
 * @var array $erreurs
 * @var Utilisateur $user
*/

echo $view->render('utilisateur/modifier/formulaire.php', [
    'form' => $form,
    'user' => $user,
    'erreurs' => $erreurs,
]);
?>