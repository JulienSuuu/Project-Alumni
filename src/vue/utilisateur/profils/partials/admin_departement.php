<?php

use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Services\UiHelper as Ui;

/** @var AdminDepartement $admin */

$contenuHtml = '<div class="columns is-multiline">'
    . Ui::field(
        'Département rattaché',
        $admin->getDepartement()?->description,
        'is-full',
        'Aucun département renseigné',
        'has-text-weight-medium'
    )
    . '</div>';
?>

<?= Ui::box('Rattachement pédagogique', 'fas fa-building', 'has-text-info', $contenuHtml) ?>
