<?php
/**
 * @var View $view
 * @var Alumni $user
 * @var AlumniCreateDtoForm $form
 * @var array $erreurs
 */
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;


$extra = static function (PersonForm $form) use ($view, $erreurs): string {
    return $view->render('utilisateur/modifier/partials/alumni.php', ['form' => $form, 'erreurs' => $erreurs]);

};

echo $view->render('utilisateur/modifier/formulaire', [
    'form' => $form,
    'erreurs' => $erreurs,
    'user' => $user,
    'extra' => $extra,
]);
