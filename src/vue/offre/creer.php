<?php

use WebApp\HTML\UiHelper as UI;
use WebApp\Modele\DataObject\enum\TypeOffre;
use WebApp\Services\UrlService;

/**
 * @var TypeOffre[] $typesOffres
 * @var array<string, string> $niveaux
 * @var array<string, string> $departements
 * @var array<string, mixed> $oldData
 * @var array<string, string> $errors
 */

$err = $errors ?? [];
$old = $oldData ?? [];

$selectedType = (string)($old['type'] ?? '');
$selectedNiveau = (string)($old['niveauRecherche'] ?? '');
$selectedDeps = is_array($old['departements'] ?? null) ? $old['departements'] : [];

$dateMin = date('Y-m-d');
$dateValiditeDefaut = date('Y-m-d', strtotime('+60 days'));
?>

<div class="container is-max-desktop my-5">
    <div class="is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap mb-5" style="gap: 12px;">
        <div>
            <?= UI::tag(label: 'ESPACE ALUMNI', figure: 'is-rounded', extraClasses: 'has-text-weight-bold mb-2') ?>
            <h1 class="title is-3 mb-1" style="color: #202733;">Créer une nouvelle offre</h1>
            <p class="is-size-7 text-secondary-custom">
                Déposez une opportunité de stage, d'alternance ou d'emploi pour que le PREA et les départements ciblés puissent la diffuser aux étudiants.
            </p>
        </div>

        <a href="<?= UrlService::generateUrl('hub', 'offres') ?>" class="button is-white" style="border: 1px solid #D1D5DB; color: #202733;">
            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
            <span>Retour aux offres</span>
        </a>
    </div>

    <?php if (!empty($err['global'])): ?>
        <div class="notification is-danger is-light mb-4">
            <?= UI::e($err['global']) ?>
        </div>
    <?php endif; ?>

    <div class="surface-card p-5">
        <form id="form" method="POST" action="<?= UrlService::generateUrl('hub', 'offres/creation') ?>" enctype="multipart/form-data">

            <div class="columns">
                <div class="column is-two-thirds">
                    <div class="field">
                        <label class="label" for="titre">Intitulé du poste <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['titre']) ? 'is-danger' : '' ?>"
                                   type="text" id="titre" name="titre" required maxlength="150"
                                   placeholder="Ex : Stage Développeur Full-Stack PHP"
                                   value="<?= UI::e((string)($old['titre'] ?? '')) ?>">
                        </div>
                        <?php if (isset($err['titre'])): ?>
                            <p class="help is-danger"><?= UI::e($err['titre']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-one-third">
                    <div class="field">
                        <label class="label" for="type">Type de proposition <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <div class="select is-fullwidth <?= isset($err['type']) ? 'is-danger' : '' ?>">
                                <select name="type" id="type" required>
                                    <option value="">Sélectionner un type</option>
                                    <?php foreach ($typesOffres as $typeOffre): ?>
                                        <option value="<?= UI::e($typeOffre->value) ?>" <?= $selectedType === $typeOffre->value ? 'selected' : '' ?>>
                                            <?= UI::e($typeOffre->value) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <?php if (isset($err['type'])): ?>
                            <p class="help is-danger"><?= UI::e($err['type']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="columns">
                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="nomEntrepriseRecrutante">Entreprise qui recrute <span class="has-text-danger">*</span></label>
                        <div class="control has-icons-left">
                            <input class="input <?= isset($err['nomEntrepriseRecrutante']) ? 'is-danger' : '' ?>"
                                   type="text" id="nomEntrepriseRecrutante" name="nomEntrepriseRecrutante" required maxlength="120"
                                   placeholder="Ex : Capgemini, Sanofi..."
                                   value="<?= UI::e((string)($old['nomEntrepriseRecrutante'] ?? '')) ?>">
                            <span class="icon is-small is-left"><i class="fas fa-building"></i></span>
                        </div>
                        <?php if (isset($err['nomEntrepriseRecrutante'])): ?>
                            <p class="help is-danger"><?= UI::e($err['nomEntrepriseRecrutante']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="localisation">Localisation du poste <span class="has-text-danger">*</span></label>
                        <div class="control has-icons-left">
                            <input class="input <?= isset($err['localisation']) ? 'is-danger' : '' ?>"
                                   type="text" id="localisation" name="localisation" required maxlength="120"
                                   placeholder="Ex : Montpellier (34)"
                                   value="<?= UI::e((string)($old['localisation'] ?? '')) ?>">
                            <span class="icon is-small is-left"><i class="fas fa-location-dot"></i></span>
                        </div>
                        <?php if (isset($err['localisation'])): ?>
                            <p class="help is-danger"><?= UI::e($err['localisation']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="columns">
                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="niveauRecherche">Niveau recherché / Prérequis <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <div class="select is-fullwidth <?= isset($err['niveauRecherche']) ? 'is-danger' : '' ?>">
                                <select name="niveauRecherche" id="niveauRecherche" required>
                                    <option value="">Sélectionner le niveau requis</option>
                                    <?php foreach ($niveaux as $codeNiveau => $labelNiveau): ?>
                                        <option value="<?= UI::e($codeNiveau) ?>" <?= $selectedNiveau === $codeNiveau ? 'selected' : '' ?>>
                                            <?= UI::e($labelNiveau) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <?php if (isset($err['niveauRecherche'])): ?>
                            <p class="help is-danger"><?= UI::e($err['niveauRecherche']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="contact">Contact pour candidature (email ou téléphone)</label>
                        <div class="control has-icons-left">
                            <input class="input" type="text" id="contact" name="contact" maxlength="150"
                                   placeholder="Ex : recrutement@entreprise.fr ou 04 67 ..."
                                   value="<?= UI::e((string)($old['contact'] ?? '')) ?>">
                            <span class="icon is-small is-left"><i class="fas fa-envelope"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="columns">
                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="dateDebut">Date de début souhaitée <span class="has-text-danger">*</span></label>
                        <div class="control">
                            <input class="input <?= isset($err['dateDebut']) ? 'is-danger' : '' ?>"
                                   type="date" id="dateDebut" name="dateDebut" min="<?= $dateMin ?>" required
                                   value="<?= UI::e((string)($old['dateDebut'] ?? '')) ?>">
                        </div>
                        <?php if (isset($err['dateDebut'])): ?>
                            <p class="help is-danger"><?= UI::e($err['dateDebut']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="column is-half">
                    <div class="field">
                        <label class="label" for="dateFin">Date de validité de l'offre (par défaut 60 jours)</label>
                        <div class="control">
                            <input class="input <?= isset($err['dateFin']) ? 'is-danger' : '' ?>"
                                   type="date" id="dateFin" name="dateFin" min="<?= $dateMin ?>"
                                   value="<?= UI::e((string)($old['dateFin'] ?? $dateValiditeDefaut)) ?>">
                        </div>
                        <?php if (isset($err['dateFin'])): ?>
                            <p class="help is-danger"><?= UI::e($err['dateFin']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="field mb-4">
                <label class="label">Département(s) ciblé(s) <span class="has-text-danger">*</span></label>
                <div class="is-flex is-flex-wrap-wrap" style="gap: 10px;">
                    <?php foreach ($departements as $codeDep => $nomDep): ?>
                        <label class="checkbox is-flex is-align-items-center py-2 px-3"
                               style="border: 1px solid #E5E7EB; border-radius: 6px; background-color: #F9FAFB; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="departements[]" value="<?= UI::e($codeDep) ?>"
                                <?= in_array($codeDep, $selectedDeps, true) ? 'checked' : '' ?>>
                            <span class="is-size-7 has-text-weight-semibold"><?= UI::e($nomDep) ?> (<?= UI::e($codeDep) ?>)</span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($err['departements'])): ?>
                    <p class="help is-danger"><?= UI::e($err['departements']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field mb-4">
                <label class="label" for="motsCles">Mots-clés (compétences, outils...)</label>
                <div class="control has-icons-left">
                    <input class="input" type="text" id="motsCles" name="motsCles" maxlength="200"
                           placeholder="Ex : PHP, SQL, Docker, Gestion de projet..."
                           value="<?= UI::e((string)($old['motsCles'] ?? '')) ?>">
                    <span class="icon is-small is-left"><i class="fas fa-tags"></i></span>
                </div>
            </div>

            <div class="field mb-4">
                <label class="label" for="description">Texte de présentation du poste & prérequis <span class="has-text-danger">*</span></label>
                <div class="control">
                    <textarea class="textarea <?= isset($err['description']) ? 'is-danger' : '' ?>"
                              id="description" name="description" rows="4" required maxlength="1000"
                              placeholder="Décrivez les missions proposées, le contexte de l'équipe et les prérequis attendus..."><?= UI::e((string)($old['description'] ?? '')) ?></textarea>
                </div>
                <?php if (isset($err['description'])): ?>
                    <p class="help is-danger"><?= UI::e($err['description']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field mt-4">
                <label class="label">Fiche de poste associée (PDF optionnel)</label>
                <div id="uploadFicheOffre" class="file has-name">
                    <label class="file-label">
                        <input class="file-input" type="file" name="fichierPDF" accept="application/pdf,.pdf">
                        <span class="file-cta">
                            <span class="file-icon"><i class="fas fa-file-pdf"></i></span>
                            <span class="file-label">Joindre un PDF</span>
                        </span>
                        <span class="file-name">Aucun fichier sélectionné</span>
                    </label>
                </div>
                <?php if (isset($err['fichierPDF'])): ?>
                    <p class="help is-danger"><?= UI::e($err['fichierPDF']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field mt-5 is-grouped is-grouped-right">
                <div class="control">
                    <a href="<?= UrlService::generateUrl('hub', 'offres') ?>" class="button is-light">Annuler</a>
                </div>
                <div class="control">
                    <button id="btnSubmit" type="submit" class="button btn-primary-custom has-text-weight-semibold">
                        <span class="icon"><i class="fas fa-paper-plane"></i></span>
                        <span>Publier l'offre</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script type="module" src="js/buttonSubmitMain.js"></script>
    <script>
        const pdfInput = document.querySelector('#uploadFicheOffre input[type=file]');
        if (pdfInput) {
            pdfInput.addEventListener('change', () => {
                if (pdfInput.files.length > 0) {
                    document.querySelector('#uploadFicheOffre .file-name').textContent = pdfInput.files[0].name;
                }
            });
        }
    </script>
</div>