<?php
/**
 * @var View $view
 * @var Alumni $profil
 * @var string $actions
 */
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

$extra = static function (Utilisateur $profil) use ($view): string {
    return $view->render("utilisateur/profils/partials/alumni", ["alumni" => $profil]);
};


echo $view->render("utilisateur/profils/profil", [
    "profil" => $profil,
    "actions" => $actions,
    "extra" => $extra
]);


