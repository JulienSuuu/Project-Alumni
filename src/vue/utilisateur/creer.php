<?php

declare(strict_types=1);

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

if ($oldData instanceof AbstractFormDto) {
    $oldData->syncValuesFromProperties();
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

    <?php require __DIR__ . '/../flash.php' ?>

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
                        <div class="field">
                            <label class="label" for="numEtudiant">Numéro étudiant</label>
                            <div class="control">
                                <input class="input <?= !empty($err['numEtudiant']) ? 'is-danger' : '' ?>" type="text" id="numEtudiant" name="numEtudiant" maxlength="8" pattern="\d{8}" placeholder="8 chiffres" value="<?= htmlspecialchars(($oldData instanceof AlumniCreateDtoForm) ? ($oldData->numEtudiant ?? '') : '', ENT_QUOTES, 'UTF-8') ?>" <?= $selectedRole === 'Alumni' ? '' : 'disabled' ?>>
                            </div>
                            <?= $renderErrorHelp('numEtudiant') ?>
                        </div>
                    </div>

                    <div class="column is-half">
                        <div class="field">
                            <label class="label" for="dateNaissance">Date de naissance</label>
                            <div class="control">
                                <input class="input <?= !empty($err['dateNaissance']) ? 'is-danger' : '' ?>" type="date" id="dateNaissance" name="dateNaissance" value="<?= htmlspecialchars(($oldData instanceof AlumniCreateDtoForm) ? ($oldData->dateNaissance ?? '') : '', ENT_QUOTES, 'UTF-8') ?>" <?= $selectedRole === 'Alumni' ? '' : 'disabled' ?>>
                            </div>
                            <?= $renderErrorHelp('dateNaissance') ?>
                        </div>
                    </div>
                </div>

                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label class="label" for="parcours">Parcours</label>
                            <div class="control">
                                <div class="select is-fullwidth <?= !empty($err['parcours']) ? 'is-danger' : '' ?>">
                                    <select id="parcours" name="parcours" <?= $selectedRole === 'Alumni' ? '' : 'disabled' ?>>
                                        <option value="">Sélectionner un parcours</option>
                                        <?php foreach ($parcoursList as $parcours): ?>
                                            <?php $selectedParcours = ($oldData instanceof AlumniCreateDtoForm) ? ($oldData->parcours ?? '') : ''; ?>
                                            <option value="<?= htmlspecialchars($parcours->nomParcours, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedParcours === $parcours->nomParcours ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($parcours->description, ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <?= $renderErrorHelp('parcours') ?>
                        </div>
                    </div>

                    <div class="column is-half">
                        <div class="field">
                            <label class="label" for="anneeObtention">Année d'obtention</label>
                            <div class="control">
                                <input class="input <?= !empty($err['anneeObtention']) ? 'is-danger' : '' ?>"
                                       type="number"
                                       id="anneeObtention"
                                       name="anneeObtention"
                                       min="1968"
                                       max="<?= date('Y') ?>"
                                       placeholder="Ex: <?= date('Y') ?>"
                                       value="<?= htmlspecialchars(($oldData instanceof AlumniCreateDtoForm) ? ($oldData->anneeObtention ?? '') : '', ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $selectedRole === 'Alumni' ? '' : 'disabled' ?>>
                            </div>
                            <?= $renderErrorHelp('anneeObtention') ?>
                        </div>
                    </div>
                </div>
            </div>

            <div id="fields-ROLE_DEPARTEMENT" class="role-specific-container p-4 mb-4" style="<?= $selectedRole === 'Departement' ? '' : 'display: none;' ?>">
                <h3 class="title is-6 mb-3" style="color: #202733;"><i class="fas fa-building mr-2 text-info"></i> Informations Département</h3>

                <div class="field">
                    <label class="label" for="departement">Département rattaché</label>
                    <div class="control">
                        <div class="select is-fullwidth <?= !empty($err['departement']) ? 'is-danger' : '' ?>">
                            <select id="departement" name="departement" <?= $selectedRole === 'Departement' ? '' : 'disabled' ?>>
                                <option value="">Sélectionner un département</option>
                                <?php foreach ($departementsList as $dept): ?>
                                    <?php $selectedDept = ($oldData instanceof DepartmentCreateDtoForm) ? ($oldData->departement ?? '') : ''; ?>
                                    <option value="<?= htmlspecialchars($dept->nomDepartement, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedDept === $dept->nomDepartement ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dept->description, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <?= $renderErrorHelp('departement') ?>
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