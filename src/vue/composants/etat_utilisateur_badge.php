<?php

use WebApp\HTML\UiHelper as UI;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;

/**
 * @var ?EtatUtilisateur $etat
 * @var bool|null $lowerCase
 * @var View $view
 */

$lowerCase??= false;

$view->addStyle('badges.css');
$etatConfig = match ($etat?->name) {
    'ACTIF'    => ['class' => 'badge-etat-actif', 'label' => 'ACTIF'],
    'SUSPENDU' => ['class' => 'badge-etat-suspendu', 'label' => 'SUSPENDU'],
    'INVITE'   => ['class' => 'badge-etat-invite', 'label' => 'INVITÉ'],
    'ARCHIVE'  => ['class' => 'badge-etat-archive', 'label' => 'ARCHIVÉ'],
    default    => ['class' => 'badge-etat-inconnu', 'label' => 'INCONNU'],
};

if ($lowerCase) {
    $lower = mb_strtolower($etatConfig['label'], 'UTF-8');
    $label = mb_strtoupper(mb_substr($lower, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($lower, 1, null, 'UTF-8');
} else {
    $label = $etatConfig['label'];}
?>

<?=UI::tag(label: $label, color: '', light: false, extraClasses: trim('has-text-weight-bold ' . $etatConfig['class'])) ?>