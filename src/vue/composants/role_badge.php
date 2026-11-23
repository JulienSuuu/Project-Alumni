<?php

use WebApp\HTML\UiHelper as UI;

/**
 * @var \WebApp\HTML\View $view
 * @var string $roleName
 * @var bool|null $lowerCase
 * @var string|null $icon
 */

$view->addStyle("badges.css");

$lowerCase??= false;
$icon ??= null;

$roleConfig = match (strtoupper(trim($roleName))) {
    'ADMINSYSTEM' => ['class' => 'badge-role-admin', 'label' => 'ADMINISTRATEUR'],
    'DEPARTEMENT' => ['class' => 'badge-role-departement', 'label' => 'DÉPARTEMENT'],
    'PREA'        => ['class' => 'badge-role-prea', 'label' => 'PREA'],
    default       => ['class' => 'is-link is-light', 'label' => 'ALUMNI'],
};

if ($lowerCase) {
    $lower = mb_strtolower($roleConfig['label'], 'UTF-8');
    $label = mb_strtoupper(mb_substr($lower, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($lower, 1, null, 'UTF-8');
} else {
    $label = $roleConfig['label'];
}$extraClasses = trim('has-text-weight-bold ' . $roleConfig['class']);
?>

<?= UI::tag(
    label: $label,
    color: '',
    light: false,
    icon: $icon,
    extraClasses: $extraClasses
);?>
