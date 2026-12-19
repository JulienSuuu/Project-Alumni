<?php

declare(strict_types=1);

use WebApp\HTML\ExtraHTML;
use WebApp\HTML\Form\FormOptions;
use WebApp\HTML\Form\FormRenderer;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\DepartmentCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Services\UrlService;

/**
 * @var Departement[] $departementsList
 * @var Parcours[] $parcoursList
 * @var UserCreateDtoForm $oldData
 * @var FormOptions|null $formOptions
 * @var array<string, mixed>|null $errors
 * @var View $view
 */

$err = $errors ?? [];
$selectedRole = $oldData->role ?? '';
$alumniDto = null;
$departementDto = null;

if($selectedRole === ''){
     $alumniDto = new AlumniCreateDtoForm();
     $departementDto = new DepartmentCreateDtoForm();
}

$renderer = new FormRenderer();
$formOptions ??= new FormOptions()->set('role', Role::forSelect());

$renderErrorHelp = static function (string $key) use ($err): string {
    if (empty($err[$key])) {
        return '';
    }

    $messages = is_array($err[$key]) ? $err[$key] : [$err[$key]];
    $html = '';
    foreach ($messages as $message) {
        if (is_scalar($message)) {
            $html .= '<p class="help is-danger">' . htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') . '</p>';
        }
    }

    return $html;
};

$view->addStyle("field.css");
?>

<style>
    .role-specific-container {
        background-color: #F9FAFB;
        border-radius: 6px;
        border: 1px solid #E5E7EB;
        border-left-width: 4px;
    }
</style>

<div class="container is-max-desktop my-5">
    <div class="is-flex is-justify-content-space-between is-align-items-center mb-5">
        <div>
            <span class="tag is-info is-light has-text-weight-bold mb-2">ESPACE ADMINISTRATION</span>
            <h1 class="title is-3 mb-1" style="color: #202733;">Créer un nouvel utilisateur</h1>
            <p class="is-size-7 text-secondary-custom">Renseignez les informations ci-dessous pour créer un compte.</p>
        </div>
        <a href="<?= UrlService::generateUrl('hub', 'utilisateurs') ?>" class="button is-white" style="border: 1px solid #D1D5DB; color: #202733;">
            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
            <span>Retour à la liste</span>
        </a>
    </div>

    <?php if (!empty($err['global'])): ?>
        <div class="notification is-danger is-light mb-4">
            <?php foreach ((is_array($err['global']) ? $err['global'] : [$err['global']]) as $globalMsg): ?>
                <?php if (is_scalar($globalMsg)): ?>
                    <div><?= htmlspecialchars((string) $globalMsg, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="surface-card p-5">
        <form id="form" method="POST" action="<?= UrlService::generateUrl('admin', 'utilisateurs/creation') ?>">

            <div class="columns">
                <div class="column is-half">
                    <?= $renderer->renderField($oldData, 'role', $formOptions, [
                            '_placeholder' => 'Sélectionner un rôle',
                    ]) ?>
                </div>

                <div class="column is-half">
                    <?= $renderer->renderField($oldData, 'email', $formOptions, [
                            'placeholder' => 'prenom.nom@exemple.fr',
                            '_icon' => 'fas fa-envelope',
                    ]) ?>
                </div>
            </div>

            <div class="columns">
                <div class="column is-half">
                    <?= $renderer->renderField($oldData, 'prenom', $formOptions, [
                            'placeholder' => 'Prénom',
                    ]) ?>
                </div>

                <div class="column is-half">
                    <?= $renderer->renderField($oldData, 'nom', $formOptions, [
                            'placeholder' => 'Nom de famille',
                    ]) ?>
                </div>
            </div>

            <hr class="my-5" style="background-color: #E5E7EB;">

            <div id="fields-ROLE_ALUMNI" class="role-specific-container p-4 mb-4" style="<?= $selectedRole === 'Alumni' ? '' : 'display: none;' ?>">
                <h3 class="title is-6 mb-3" style="color: #202733;"><i class="fas fa-user-graduate mr-2 text-info"></i> Informations Alumni</h3>

                <div class="columns">
                    <div class="column is-half">
                        <?=$renderer->renderField($alumniDto ?? $oldData, 'numEtudiant', $formOptions, [
                                'placeHolder' => '10000000',
                        ])?>
                    </div>

                    <div class="column is-half">
                        <?=$renderer->renderField($alumniDto ?? $oldData, 'dateNaissance', $formOptions)?>
                    </div>
                </div>

                <div class="columns">
                    <div class="column is-half">
                        <?=$renderer->renderField($alumniDto ?? $oldData, "parcours", $formOptions)?>

                    </div>

                    <div class="column is-half">
                        <div class="field">
                            <?php $date = date("Y") ?>
                            <?=$renderer->renderField($alumniDto ?? $oldData, 'anneeObtention', $formOptions, [
                                    ExtraHTML::PlaceHolder->value => "Ex: {$date}"
                            ])?>
                        </div>
                    </div>
                </div>
            </div>

            <div id="fields-ROLE_DEPARTEMENT" class="role-specific-container p-4 mb-4" style="<?= $selectedRole === 'Departement' ? '' : 'display: none;' ?>">
                <h3 class="title is-6 mb-3" style="color: #202733;"><i class="fas fa-building mr-2 text-info"></i> Informations Département</h3>

                <div class="field">
                    <?=$renderer->renderField($departementDto ?? $oldData, 'departement', $formOptions)?>
                </div>
            </div>

            <div class="field mt-5 is-grouped is-grouped-right">
                <div class="control">
                    <a href="<?= UrlService::generateUrl('admin', 'utilisateurs') ?>" class="button is-light">Annuler</a>
                </div>
                <div class="control">
                    <button id="btnSubmit" type="submit" class="button btn-primary-custom has-text-weight-semibold">
                        <span class="icon"><i class="fas fa-user-plus"></i></span>
                        <span>Créer l'utilisateur</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <script type="module" src="js/buttonSubmitMain.js"></script>
</div>

<script>
    (function () {
        const roleSelect = document.getElementById('role');
        if (!roleSelect) {
            return;
        }

        function updateRoleFields() {
            const selectedRole = roleSelect.value;

            document.querySelectorAll('.role-specific-container').forEach(el => {
                el.style.display = 'none';
                el.querySelectorAll('input, select').forEach(input => {
                    input.disabled = true;
                });
            });

            if (selectedRole) {
                const activeBlock = document.getElementById('fields-' + selectedRole);
                if (activeBlock) {
                    activeBlock.style.display = 'block';
                    activeBlock.querySelectorAll('input, select').forEach(input => {
                        input.disabled = false;
                    });
                }
            }
        }

        roleSelect.addEventListener('change', updateRoleFields);

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', updateRoleFields);
        } else {
            updateRoleFields();
        }
    })();
</script>