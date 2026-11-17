<?php

use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\DepartmentCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Services\UrlService;

/**
 * @var Role[] $roles
 * @var Departement[] $departementsList
 * @var Parcours[] $parcoursList
 * @var UserCreateDtoForm $oldData
 * @var array|null $errors
 */

$err = $errors ?? [];
$selectedRole = $oldData->role ?? '';
?>

<style>
    body {
        background-color: #F3F4F6;
        color: #202733;
    }
    .container.is-max-desktop {
        max-width: 900px;
    }
    .surface-card {
        background-color: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    .btn-primary-custom {
        background-color: #3182CE;
        color: #FFFFFF;
        border: none;
    }
    .btn-primary-custom:hover {
        background-color: #2B6CB0;
        color: #FFFFFF;
    }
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
        <a href="<?= UrlService::generateUrl("admin", "utilisateurs") ?>" class="button is-white" style="border: 1px solid #D1D5DB; color: #202733;">
            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
            <span>Retour à la liste</span>
        </a>
    </div>

    <?php require __DIR__."/../flash.php" ?>

    <?php if (!empty($err['global'])): ?>
        <div class="notification is-danger is-light mb-4">
            <?= htmlspecialchars($err['global']) ?>
        </div>
    <?php endif; ?>

    <div class="surface-card p-5">
        <form id="form" method="POST" action="<?= UrlService::generateUrl("admin", "utilisateurs/creation") ?>">

            <div class="columns">
                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="role">Rôle principal <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <div class="select is-fullwidth <?= isset($err['role']) ? 'is-danger' : '' ?>">
                                <select name="role" id="role" required>
                                    <option value="">Sélectionner un rôle</option>
                                    <?php foreach ($roles as $roleEnum): ?>
                                        <option value="<?= $roleEnum->value ?>" <?= $selectedRole === $roleEnum->name ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($roleEnum->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <?php if (isset($err['role'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['role']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="email">E-mail <span class="has-text-danger">*</span></label>
                        <div class="control has-icons-left">
                            <input class="input <?= isset($err['email']) ? 'is-danger' : '' ?>" type="email" id="email" name="email" required maxlength="254" placeholder="prenom.nom@exemple.fr" value="<?= htmlspecialchars($oldData->email ?? '') ?>">
                            <span class="icon is-small is-left">
                                <i class="fas fa-envelope"></i>
                            </span>
                        </div>
                        <?php if (isset($err['email'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['email']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="columns">
                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="prenom">Prénom <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['prenom']) ? 'is-danger' : '' ?>" type="text" id="prenom" name="prenom" required maxlength="254" placeholder="Prénom" value="<?= htmlspecialchars($oldData->prenom ?? '') ?>">
                        </div>
                        <?php if (isset($err['prenom'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['prenom']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nom">Nom <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['nom']) ? 'is-danger' : '' ?>" type="text" id="nom" name="nom" required maxlength="254" placeholder="Nom de famille" value="<?= htmlspecialchars($oldData->nom ?? '') ?>">
                        </div>
                        <?php if (isset($err['nom'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($err['nom']) ?></p>
                        <?php endif; ?>
                    </div>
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
                                <input class="input <?= isset($err['numEtudiant']) ? 'is-danger' : '' ?>" type="text" id="numEtudiant" name="numEtudiant" maxlength="8" pattern="\d{8}" placeholder="8 chiffres" value="<?= htmlspecialchars(($oldData instanceof AlumniCreateDtoForm) ? $oldData->numEtudiant ?? '' : '') ?>" <?= $selectedRole === 'Alumni' ? '' : 'disabled' ?>>
                            </div>
                            <?php if (isset($err['numEtudiant'])): ?>
                                <p class="help is-danger"><?= htmlspecialchars($err['numEtudiant']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="column is-half">
                        <div class="field">
                            <label class="label" for="dateNaissance">Date de naissance</label>
                            <div class="control">
                                <input class="input <?= isset($err['dateNaissance']) ? 'is-danger' : '' ?>" type="date" id="dateNaissance" name="dateNaissance" value="<?= htmlspecialchars(($oldData instanceof AlumniCreateDtoForm) ? $oldData->dateNaissance ?? '' : '') ?>" <?= $selectedRole === 'Alumni' ? '' : 'disabled' ?>>
                            </div>
                            <?php if (isset($err['dateNaissance'])): ?>
                                <p class="help is-danger"><?= htmlspecialchars($err['dateNaissance']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="columns">
                    <div class="column is-half">
                        <div class="field">
                            <label class="label" for="parcours">Parcours</label>
                            <div class="control">
                                <div class="select is-fullwidth <?= isset($err['parcours']) ? 'is-danger' : '' ?>">
                                    <select id="parcours" name="parcours" <?= $selectedRole === 'Alumni' ? '' : 'disabled' ?>>
                                        <option value="">Sélectionner un parcours</option>
                                        <?php foreach ($parcoursList as $parcours): ?>
                                            <?php $selectedParcours = (($oldData instanceof AlumniCreateDtoForm) ? $oldData->parcours ?? '' : ''); ?>
                                            <option value="<?= htmlspecialchars($parcours->nomParcours) ?>" <?= $selectedParcours === $parcours->nomParcours ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($parcours->description) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <?php if (isset($err['parcours'])): ?>
                                <p class="help is-danger"><?= htmlspecialchars($err['parcours']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="column is-half">
                        <div class="field">
                            <label class="label" for="anneeObtention">Année d'obtention</label>
                            <div class="control">
                                <input class="input <?= isset($err['anneeObtention']) ? 'is-danger' : '' ?>"
                                       type="number"
                                       id="anneeObtention"
                                       name="anneeObtention"
                                       min="1968"
                                       max="<?= date('Y') ?>"
                                       placeholder="Ex: <?= date('Y') ?>"
                                       value="<?= htmlspecialchars(($oldData instanceof AlumniCreateDtoForm) ? $oldData->anneeObtention ?? '' : '') ?>"
                                        <?= $selectedRole === 'Alumni' ? '' : 'disabled' ?>>
                            </div>
                            <?php if (isset($err['anneeObtention'])): ?>
                                <p class="help is-danger"><?= htmlspecialchars($err['anneeObtention']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div id="fields-ROLE_DEPARTEMENT" class="role-specific-container p-4 mb-4" style="<?= $selectedRole === 'Departement' ? '' : 'display: none;' ?>">
                <h3 class="title is-6 mb-3" style="color: #202733;"><i class="fas fa-building mr-2 text-info"></i> Informations Département</h3>

                <div class="field">
                    <label class="label" for="departement">Département rattaché</label>
                    <div class="control">
                        <div class="select is-fullwidth <?= isset($err['departement']) ? 'is-danger' : '' ?>">
                            <select id="departement" name="departement" <?= $selectedRole === 'Departement' ? '' : 'disabled' ?>>
                                <option value="">Sélectionner un département</option>
                                <?php foreach ($departementsList as $dept): ?>
                                    <?php $selectedDept = (($oldData instanceof DepartmentCreateDtoForm) ? $oldData->departement ?? '' : ''); ?>
                                    <option value="<?= htmlspecialchars($dept->nomDepartement) ?>" <?= $selectedDept === $dept->nomDepartement ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dept->description) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <?php if (isset($err['departement'])): ?>
                        <p class="help is-danger"><?= htmlspecialchars($err['departement']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="field mt-5 is-grouped is-grouped-right">
                <div class="control">
                    <a href="<?= UrlService::generateUrl("admin", "utilisateurs") ?>" class="button is-light">Annuler</a>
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
    document.getElementById('role').addEventListener('change', function() {
        const selectedRole = this.value;

        document.querySelectorAll('.role-specific-container').forEach(el => {
            el.style.display = 'none';
            el.querySelectorAll('input, select').forEach(input => input.disabled = true);
        });

        if (selectedRole) {
            const activeBlock = document.getElementById('fields-' + selectedRole);
            if (activeBlock) {
                activeBlock.style.display = 'block';
                activeBlock.querySelectorAll('input, select').forEach(input => input.disabled = false);
            }
        }
    });
</script>