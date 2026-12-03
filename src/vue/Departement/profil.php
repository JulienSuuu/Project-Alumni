<?php
/**
 * @var View $view
 * @var AdminDepartement $profil
 * @var string $actions
 */
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;


$extra = static function (Utilisateur $profil) use ($view): string {
    return $view->render("utilisateur/profils/partials/admin_departement", ["admin" => $profil]);
};

echo $view->render("utilisateur/profils/profil.php", [
    "profil" => $profil,
    "actions" => $actions,
    "extra" => $extra,
]);
