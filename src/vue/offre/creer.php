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
$selectedDeps = is_array($old['departements'] ?? null) ? array_values($old['departements']) : [];

$dateMin = date('Y-m-d');
$dateValiditeDefaut = date('Y-m-d', strtotime('+60 days'));
?>

<style>
    .dept-autocomplete-wrapper {
        position: relative;
    }
    .dept-suggestions-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 30;
        background: #FFFFFF;
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        margin-top: 4px;
        max-height: 210px;
        overflow-y: auto;
        box-shadow: 0 8px 20px rgba(32, 39, 51, 0.12);
        display: none;
    }
    .dept-suggestions-list.is-open {
        display: block;
    }
    .dept-suggestion-item {
        padding: 9px 14px;
        cursor: pointer;
        font-size: 0.9rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #F3F4F6;
    }
    .dept-suggestion-item:last-child {
        border-bottom: none;
    }
    .dept-suggestion-item:hover,
    .dept-suggestion-item.is-highlighted {
        background-color: #EBF5FF;
        color: #1E429F;
    }
</style>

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
                                            <?= UI::e($typeOffre->label()) ?>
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

            <!-- Sélection multiple des départements par recherche et ajout à la liste -->
            <div class="field mb-4"
                 id="deptMultiPicker"
                 data-departements="<?= UI::e((string)json_encode($departements, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)) ?>"
                 data-initial="<?= UI::e((string)json_encode($selectedDeps, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)) ?>">
                <label class="label" for="inputDeptSearch">Département(s) ciblé(s) <span class="has-text-danger">*</span></label>

                <div class="dept-autocomplete-wrapper">
                    <div class="field has-addons mb-2">
                        <div class="control is-expanded has-icons-left">
                            <input class="input <?= isset($err['departements']) ? 'is-danger' : '' ?>"
                                   type="text"
                                   id="inputDeptSearch"
                                   autocomplete="off"
                                   placeholder="Tapez le nom d'une filière ou d'un département pour l'ajouter (ex : Informatique, GEA...)">
                            <span class="icon is-small is-left"><i class="fas fa-magnifying-glass"></i></span>
                        </div>
                        <div class="control">
                            <button type="button" id="btnAddDept" class="button is-info is-light has-text-weight-semibold">
                                <span class="icon is-small"><i class="fas fa-plus"></i></span>
                                <span>Ajouter</span>
                            </button>
                        </div>
                    </div>

                    <div id="deptSuggestionsList" class="dept-suggestions-list"></div>
                </div>

                <div class="p-3" style="background-color: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 6px; min-height: 48px;">
                    <p id="deptEmptyHint" class="is-size-7 has-text-grey mb-0">
                        Aucun département sélectionné. Recherchez une filière ci-dessus pour l'ajouter à la liste.
                    </p>
                    <div id="deptSelectedTags" class="tags mb-0" style="gap: 6px;"></div>
                    <div id="deptHiddenInputs"></div>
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

        const picker = document.getElementById('deptMultiPicker');
        if (picker) {
            const allDepts = JSON.parse(picker.dataset.departements || '{}');
            const initialDepts = JSON.parse(picker.dataset.initial || '[]');

            const searchInput = document.getElementById('inputDeptSearch');
            const addBtn = document.getElementById('btnAddDept');
            const suggestionsList = document.getElementById('deptSuggestionsList');
            const selectedTags = document.getElementById('deptSelectedTags');
            const hiddenInputs = document.getElementById('deptHiddenInputs');
            const emptyHint = document.getElementById('deptEmptyHint');

            let selectedCodes = Array.isArray(initialDepts)
                ? initialDepts.filter(code => Object.prototype.hasOwnProperty.call(allDepts, code))
                : [];

            function renderSelected() {
                selectedTags.innerHTML = '';
                hiddenInputs.innerHTML = '';
                emptyHint.style.display = selectedCodes.length === 0 ? 'block' : 'none';

                selectedCodes.forEach(code => {
                    const label = allDepts[code] || code;

                    const tag = document.createElement('span');
                    tag.className = 'tag is-info is-light is-medium has-text-weight-semibold';
                    tag.style.gap = '6px';
                    tag.textContent = label + ' (' + code + ')';

                    const delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.className = 'delete is-small';
                    delBtn.setAttribute('aria-label', 'Retirer ' + label);
                    delBtn.addEventListener('click', () => {
                        selectedCodes = selectedCodes.filter(c => c !== code);
                        renderSelected();
                        renderSuggestions(searchInput.value);
                    });

                    tag.appendChild(delBtn);
                    selectedTags.appendChild(tag);

                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'departements[]';
                    input.value = code;
                    hiddenInputs.appendChild(input);
                });
            }

            function getMatchingCodes(query) {
                const q = query.trim().toLowerCase();
                return Object.keys(allDepts).filter(code => {
                    if (selectedCodes.includes(code)) return false;
                    if (q === '') return true;
                    const label = (allDepts[code] || '').toLowerCase();
                    return code.toLowerCase().includes(q) || label.includes(q);
                });
            }

            function addDepartement(code) {
                if (!code || !Object.prototype.hasOwnProperty.call(allDepts, code)) return;
                if (!selectedCodes.includes(code)) {
                    selectedCodes.push(code);
                    renderSelected();
                }
                searchInput.value = '';
                suggestionsList.classList.remove('is-open');
            }

            function renderSuggestions(query) {
                const matches = getMatchingCodes(query);
                suggestionsList.innerHTML = '';

                if (matches.length === 0) {
                    suggestionsList.classList.remove('is-open');
                    return;
                }

                matches.forEach(code => {
                    const item = document.createElement('div');
                    item.className = 'dept-suggestion-item';

                    const nameSpan = document.createElement('span');
                    nameSpan.textContent = allDepts[code];

                    const codeTag = document.createElement('span');
                    codeTag.className = 'tag is-light is-rounded is-size-7 has-text-weight-bold';
                    codeTag.textContent = code;

                    item.appendChild(nameSpan);
                    item.appendChild(codeTag);

                    item.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        addDepartement(code);
                    });

                    suggestionsList.appendChild(item);
                });

                suggestionsList.classList.add('is-open');
            }

            searchInput.addEventListener('focus', () => renderSuggestions(searchInput.value));
            searchInput.addEventListener('input', () => renderSuggestions(searchInput.value));

            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const matches = getMatchingCodes(searchInput.value);
                    if (matches.length > 0) {
                        addDepartement(matches[0]);
                    }
                } else if (e.key === 'Escape') {
                    suggestionsList.classList.remove('is-open');
                }
            });

            addBtn.addEventListener('click', () => {
                const matches = getMatchingCodes(searchInput.value);
                if (matches.length > 0) {
                    addDepartement(matches[0]);
                } else {
                    searchInput.focus();
                }
            });

            document.addEventListener('click', (e) => {
                if (!picker.contains(e.target)) {
                    suggestionsList.classList.remove('is-open');
                }
            });

            renderSelected();
        }
    </script>
</div>