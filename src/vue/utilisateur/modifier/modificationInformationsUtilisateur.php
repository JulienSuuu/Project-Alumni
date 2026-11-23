<?php

use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;

/**
* @var View $view
* @var PersonForm $form
 * @var array $erreurs
 * @var Utilisateur $user
*/

echo $view->render('utilisateur/modifier/formulaire.php', [
    'form' => $form,
    'user' => $user,
    'erreurs' => $erreurs,
]);
?>