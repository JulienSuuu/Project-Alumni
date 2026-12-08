<?php

declare(strict_types=1);

use WebApp\HTML\Form\FormOptions;
use WebApp\HTML\Form\FormRenderer;
use WebApp\HTML\UiHelper as Ui;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationAlumni;

/**
 * @var ModificationAlumni|null $form
 * @var FormOptions|null $formOptions
 * @var View $view
 */

$formOptions ??= new FormOptions();
$form->setFieldValue('disponibilites', $form->getPositiveDisponibilites());

$disponibilitesChoices = [
        'mentorat' => 'Mentorat auprès des étudiants',
        'temoignage' => 'Témoignages et conférences',
        'jury' => 'Participation à des jurys',
        'recrutement' => 'Recrutement de stagiaires / alternants',
];
if (!$formOptions->has('disponibilites')) {
    $formOptions->set('disponibilites', $disponibilitesChoices);
}

$renderer = new FormRenderer();
ob_start();
?>
    <div class="columns is-multiline">
        <div class="column is-half">
            <?= $renderer->renderField($form, 'numEtudiant', $formOptions, [
                    'placeholder' => '8 chiffres',
            ]) ?>
        </div>

        <div class="column is-half">
            <?= $renderer->renderField($form, 'statutPro', $formOptions, [
                    'placeholder' => 'Votre statut professionnel',
                    '_icon' => 'fas fa-briefcase',
            ]) ?>
        </div>

        <div class="column is-half">
            <?= $renderer->renderField($form, 'nomUsage', $formOptions, [
                    'placeholder' => "Votre nom d'usage",
            ]) ?>
        </div>

        <div class="column is-half">
            <?= $renderer->renderField($form, 'emailSecondaire', $formOptions, [
                    'placeholder' => 'Votre email secondaire',
                    '_icon' => 'fas fa-envelope',
            ]) ?>
        </div>

        <div class="column is-half">
            <?= $renderer->renderField($form, 'lienLinkedin', $formOptions, [
                    'placeholder' => 'https://www.linkedin.com/in/...',
                    '_icon' => 'fab fa-linkedin',
            ]) ?>
        </div>
    </div>
<?php
$alumniHtml = (string) ob_get_clean();

ob_start();
?>
    <div id="disponibilites-group">
        <?= $renderer->renderField($form, 'disponibilites', $formOptions, [
                'control_class' => 'dispo-grid',
                'label_class' => 'dispo-item',
                'checkbox_class' => 'dispo-input',
                'text_class' => 'dispo-text',
        ]) ?>
    </div>
    <?php $view->addStyle("disponibilite_checkbox.css?v1") ?>
    <script>
        (function () {
            const container = document.getElementById('disponibilites-group');
            if (!container) return;

            function syncDispoIndicators() {
                container.querySelectorAll('.dispo-item').forEach(label => {
                    const checkbox = label.querySelector('input[type="checkbox"]');
                    if (!checkbox) return;
                    label.classList.toggle('is-checked', checkbox.checked);
                });
            }

            container.addEventListener('change', event => {
                if (event.target && event.target.matches('input[type="checkbox"]')) {
                    syncDispoIndicators();
                }
            });

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', syncDispoIndicators);
            } else {
                syncDispoIndicators();
            }
        })();
    </script>
<?php
$disposHtml = (string) ob_get_clean();
?>

<?= Ui::box('Informations Alumni', 'fas fa-user-graduate', 'has-text-info', $alumniHtml) ?>
<?= Ui::box('Engagements & Disponibilités', 'fas fa-handshake', 'has-text-warning', $disposHtml) ?>