<?php
/**
 * @var View $view
 * @var AdminDepartement $user
 * @var DepartmentCreateDtoForm $form
 * @var array $erreurs
 */
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;
use WebApp\Modele\DataObject\Form\UserCreation\DepartmentCreateDtoForm;


$extra = static function (PersonForm $form) use ($view, $erreurs): string {
    return $view->render('utilisateur/modifier/partials/admin_departement', ['form' => $form, 'erreurs' => $erreurs]);

};

echo $view->render('utilisateur/modifier/formulaire', [
    'form' => $form,
    'erreurs' => $erreurs,
    'user' => $user,
    'extra' => $extra,
]);

