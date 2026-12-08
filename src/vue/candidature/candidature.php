<?php

declare(strict_types=1);

use WebApp\HTML\Form\FormRenderer;
use WebApp\HTML\UiHelper as Ui;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\Form\CandidatureFormDto;
use WebApp\Services\UrlService;

/**
 * @var CandidatureFormDto $oldCandidature
 * @var array<string, string> $listeDepartementsJson
 * @var string|null $listeDiplomesJson
 * @var string|null $listeParcoursJson
 * @var array<string, mixed> $erreurs
 * @var View $view
 */
$renderer = new FormRenderer();
$view->addStyle('field.css');

ob_start();
?>
<div class="columns is-multiline is-variable is-4 mb-2">
    <div class="column is-half-tablet">
        <?= $renderer->renderField($oldCandidature, 'nom', extraAttributes: [
                'placeholder' => 'Votre nom',
        ]) ?>
    </div>
    <div class="column is-half-tablet">
        <?= $renderer->renderField($oldCandidature, 'prenom', extraAttributes: [
                'placeholder' => 'Votre prénom',
        ]) ?>
    </div>
</div>

<div class="columns is-multiline is-variable is-4 mb-1">
    <div class="column is-half-tablet">
        <?= $renderer->renderField($oldCandidature, 'email', extraAttributes: [
                'placeholder' => 'exemple@etu.umontpellier.fr',
                '_icon' => 'fas fa-envelope',
        ]) ?>
    </div>
    <div class="column is-half-tablet">
        <?= $renderer->renderField($oldCandidature, 'dateNaissance', extraAttributes: [
                '_icon' => 'fas fa-calendar',
        ]) ?>
    </div>
</div>
<?php
$identiteHtml = (string) ob_get_clean();

ob_start();
?>
<div class="columns is-multiline is-variable is-4 mb-2">
    <div class="column is-half-tablet">
        <div class="field">
            <label class="label" for="departement">Département d'origine</label>
            <div class="control has-icons-left">
                <div class="select is-fullwidth <?= isset($erreurs['departement']) ? 'is-danger' : '' ?>">
                    <select name="departement" id="departement" required>
                        <option value="">Sélectionnez votre département</option>
                        <?php foreach ($listeDepartementsJson as $valeur => $libelle): ?>
                            <option value="<?= htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= ($oldCandidature->departement ?? '') === $valeur ? 'selected' : '' ?>>
                                <?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <span class="icon is-small is-left">
                        <i class="fas fa-building"></i>
                    </span>
            </div>
            <?php if (isset($erreurs['departement'])): ?>
                <p class="help is-danger"><?= htmlspecialchars((string) $erreurs['departement'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="column is-half-tablet">
        <?= $renderer->renderField($oldCandidature, 'numEtudiant', extraAttributes: [
                'placeholder' => 'Ex: 22100000',
                '_icon' => 'fas fa-id-card',
        ]) ?>
    </div>
</div>

<div class="columns is-multiline is-variable is-4 mb-2">
    <div class="column is-half-tablet">
        <div class="field">
            <label class="label" for="diplome">Diplôme obtenu</label>
            <div class="control has-icons-left">
                <div class="select is-fullwidth <?= isset($erreurs['diplome']) ? 'is-danger' : '' ?>">
                    <select name="diplome" id="diplome" required>
                        <option value="">Sélectionnez d'abord un département</option>
                    </select>
                </div>
                <span class="icon is-small is-left">
                        <i class="fas fa-graduation-cap"></i>
                    </span>
            </div>
            <?php if (isset($erreurs['diplome'])): ?>
                <p class="help is-danger"><?= htmlspecialchars((string) $erreurs['diplome'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="column is-half-tablet" id="conteneurParcours" style="display: none;">
        <div class="field">
            <label class="label" for="parcours">Parcours suivi</label>
            <div class="control has-icons-left">
                <div class="select is-fullwidth <?= isset($erreurs['parcours']) ? 'is-danger' : '' ?>">
                    <select name="parcours" id="parcours">
                        <option value="">Sélectionnez le parcours</option>
                    </select>
                </div>
                <span class="icon is-small is-left">
                        <i class="fas fa-map-signs"></i>
                    </span>
            </div>
            <?php if (isset($erreurs['parcours'])): ?>
                <p class="help is-danger"><?= htmlspecialchars((string) $erreurs['parcours'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="columns is-multiline is-variable is-4 mb-1">
    <div class="column is-half-tablet">
        <?= $renderer->renderField($oldCandidature, 'anneeObtention', extraAttributes: [
                'placeholder' => date('Y'),
                '_icon' => 'fas fa-history',
        ]) ?>
    </div>
</div>
<?php
$parcoursHtml = (string) ob_get_clean();
?>

<section class="section py-5">
    <div class="container px-5">
        <h1 class="title is-3 has-text-centered mb-5">Candidature Spontanée - Alumni IUT</h1>

        <?php if (!empty($erreurs['global'])): ?>
            <div class="notification is-danger is-light mb-5">
                <?= htmlspecialchars((string) $erreurs['global'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form id="formCandidature"
              action="<?= UrlService::generateUrl('candidature', 'confirmer') ?>"
              method="POST"
              data-diplomes='<?= $listeDiplomesJson ?? '{}' ?>'
              data-parcours='<?= $listeParcoursJson ?? '{}' ?>'
              data-ancienDiplome="<?= htmlspecialchars($oldCandidature->diplome ?? '', ENT_QUOTES, 'UTF-8') ?>"
              data-ancienParcours="<?= htmlspecialchars($oldCandidature->parcours ?? '', ENT_QUOTES, 'UTF-8') ?>">




            <?= Ui::box('Identité & Contact', 'fas fa-id-card', 'has-text-info', $identiteHtml) ?>
            <?= Ui::box('Parcours universitaire', 'fas fa-graduation-cap', 'has-text-warning', $parcoursHtml) ?>

            <div class="field mt-5">
                <div class="control">
                    <button id="btnSubmit" class="button is-primary is-fullwidth" type="submit">
                        Soumettre ma demande d'inscription
                    </button>
                </div>
            </div>
        </form>

        <script type="module" src="/js/candidatureMain.js"></script>
    </div>
</section>