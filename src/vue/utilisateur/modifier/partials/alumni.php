<?php

use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationAlumni;
use WebApp\Services\UiHelper as Ui;

/**
 * @var ModificationAlumni|null $form
 * @var array<string, string> $erreurs
 */

$erreurs ??= [];
$nomPattern = '^[A-Za-zÀ-ÖØ-öø-ÿ]+([\s\'\-][A-Za-zÀ-ÖØ-öø-ÿ]+)*$';
$nomTitle = "Lettres, espaces, apostrophes et tirets simples uniquement (ex: Jean-Luc, Jean Luc)";

$alumniHtml = '<div class="columns is-multiline">'
    . '<div class="column is-half">'
    . Ui::formInput(
        name: 'nomUsage',
        label: "Nom d'usage",
        type: 'text',
        value: $form?->nomUsage ?? '',
        error: $erreurs["nom d'usage"] ?? ($erreurs['nomUsage'] ?? null),
        placeholder: "Votre nom d'usage",
        pattern: $nomPattern,
        title: $nomTitle,
        required: false,
        maxLength: 50
    )
    . '</div>'
    . '<div class="column is-half">'
    . Ui::formInput(
        name: 'statutPro',
        label: 'Statut professionnel',
        type: 'text',
        value: $form?->statutPro ?? '',
        error: $erreurs['Statut professionnel'] ?? ($erreurs['statutPro'] ?? null),
        placeholder: 'Votre statut professionnel',
        faIcon: 'fas fa-briefcase',
        required: false,
        maxLength: 100
    )
    . '</div>'
    . '<div class="column is-half">'
    . Ui::formInput(
        name: 'emailSecondaire',
        label: 'Adresse email secondaire',
        type: 'email',
        value: $form?->emailSecondaire ?? '',
        error: $erreurs['emailSecondaire'] ?? null,
        placeholder: 'Votre email secondaire',
        faIcon: 'fas fa-envelope',
        required: false,
        maxLength: 254
    )
    . '</div>'
    . '<div class="column is-half">'
    . Ui::formInput(
        name: 'lienLinkedin',
        label: 'Lien LinkedIn',
        type: 'text',
        value: $form?->lienLinkedin ?? '',
        error: $erreurs['lienLinkedin'] ?? null,
        placeholder: 'https://www.linkedin.com/in/...',
        faIcon: 'fab fa-linkedin',
        required: false,
        maxLength: 255
    )
    . '</div>'
    . '</div>';
?>

<?= Ui::box('Informations Alumni', 'fas fa-user-graduate', 'has-text-info', $alumniHtml) ?>