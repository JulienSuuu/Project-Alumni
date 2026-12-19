<?php

declare(strict_types=1);

use WebApp\HTML\DataObject\CriteriaBarConfig;

/**
 * @var ?CriteriaBarConfig $criteriaBarConfig
 */
if (!isset($criteriaBarConfig)) {
    return;
}

$config = $criteriaBarConfig;
$componentId = 'criteria-bar-' . substr(md5(spl_object_hash($config)), 0, 8);
$modalId = $componentId . '-modal';
$formSelector = htmlspecialchars($config->formSelector, ENT_QUOTES, 'UTF-8');
$rawFormSelector = trim($config->formSelector);
$formAttrId = preg_match('/^#?[A-Za-z][\w\-:.]*$/', $rawFormSelector)
        ? ltrim($rawFormSelector, '#')
        : '';
$operatorsJson = htmlspecialchars(
        json_encode([
                'default' => $config->defaultOperators,
                'byField' => $config->fieldOperators,
                'fieldLabels' => $config->fields,
                'fieldTypes' => $config->fieldTypes ?? [],
                'fieldConstraints' => $config->fieldConstraints ?? [],
        ], JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
        ENT_QUOTES,
        'UTF-8'
);
$firstKey = array_key_first($config->fields);
$initialOperators = $firstKey !== null
        ? ($config->fieldOperators[$firstKey] ?? $config->defaultOperators)
        : $config->defaultOperators;

$initialWhere = [];

foreach ($criteriaBarConfig->activeCriteria as $opKey => $fieldsMap) {
    if (!is_string($opKey) || !is_array($fieldsMap)) {
        continue;
    }
    $op = trim($opKey);
    if ($op === '') {
        continue;
    }
    foreach ($fieldsMap as $fieldKey => $values) {
        if (!is_string($fieldKey)) {
            continue;
        }
        $field = trim($fieldKey);
        if ($field === '') {
            continue;
        }

        if ($op === 'between' && is_array($values)) {
            $mins = is_array($values['min'] ?? null) ? array_values($values['min']) : [];
            $maxs = is_array($values['max'] ?? null) ? array_values($values['max']) : [];
            $count = max(count($mins), count($maxs));
            for ($i = 0; $i < $count; $i++) {
                $minVal = isset($mins[$i]) ? trim((string) $mins[$i]) : '';
                $maxVal = isset($maxs[$i]) ? trim((string) $maxs[$i]) : '';
                if ($minVal !== '' || $maxVal !== '') {
                    $initialWhere[] = [
                            'field' => $field,
                            'op' => 'between',
                            'min' => $minVal,
                            'max' => $maxVal,
                    ];
                }
            }
        } elseif (is_array($values)) {
            foreach ($values as $val) {
                if (is_scalar($val)) {
                    $strVal = trim((string) $val);
                    if ($strVal !== '') {
                        $initialWhere[] = [
                                'field' => $field,
                                'op' => $op,
                                'value' => $strVal,
                        ];
                    }
                }
            }
        }
    }
}
$initialWhereJson = htmlspecialchars(
        json_encode($initialWhere, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
        ENT_QUOTES,
        'UTF-8'
);
?>

<style>
    @media screen and (max-width: 1023px) {
        .criteria-mobile-trigger {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            z-index: 15;
        }

        #<?= htmlspecialchars($componentId, ENT_QUOTES, 'UTF-8') ?> .criteria-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 40;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

        #<?= htmlspecialchars($componentId, ENT_QUOTES, 'UTF-8') ?> .criteria-modal.is-active {
        display: flex;
    }

        #<?= htmlspecialchars($componentId, ENT_QUOTES, 'UTF-8') ?> .criteria-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 41;
        background-color: rgba(10, 10, 10, 0.55);
    }

        #<?= htmlspecialchars($componentId, ENT_QUOTES, 'UTF-8') ?> .criteria-modal-card {
        position: relative;
        z-index: 42;
        width: 100%;
        max-width: 540px;
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
        margin-bottom: 0;
    }
    }

    @media screen and (min-width: 1024px) {
        .criteria-mobile-trigger,
        #<?= htmlspecialchars($componentId, ENT_QUOTES, 'UTF-8') ?> .criteria-modal-backdrop,
        #<?= htmlspecialchars($componentId, ENT_QUOTES, 'UTF-8') ?> .criteria-modal-close {
        display: none !important;
    }

        #<?= htmlspecialchars($componentId, ENT_QUOTES, 'UTF-8') ?> .criteria-sidebar {
        position: relative;
        z-index: 10;
        max-height: calc(100vh - 5.5rem);
        display: flex;
        flex-direction: column;
    }
    }
</style>

<div
        id="<?= htmlspecialchars($componentId, ENT_QUOTES, 'UTF-8') ?>"
        data-form-selector="<?= $formSelector ?>"
        data-operators="<?= $operatorsJson ?>"
        data-initial-where="<?= $initialWhereJson ?>"
>
    <div class="criteria-mobile-trigger is-hidden-desktop">
        <button
                type="button"
                class="button is-small is-white"
                style="border: 1px solid #dbdbdb;"
                data-crit-open-modal
                aria-controls="<?= htmlspecialchars($modalId, ENT_QUOTES, 'UTF-8') ?>"
                aria-expanded="false"
        >
            <span class="icon is-small has-text-link"><i class="fas fa-sliders"></i></span>
            <span><?= htmlspecialchars($config->title, ENT_QUOTES, 'UTF-8') ?></span>
        </button>
    </div>

    <div id="<?= htmlspecialchars($modalId, ENT_QUOTES, 'UTF-8') ?>" class="criteria-modal" data-crit-modal role="dialog" aria-modal="true" aria-label="<?= htmlspecialchars($config->title, ENT_QUOTES, 'UTF-8') ?>">
        <div class="criteria-modal-backdrop" data-crit-close-modal></div>

        <aside
                class="box p-4 criteria-sidebar criteria-modal-card"
                style="max-width: 100%; box-sizing: border-box;"
        >
            <div class="level is-mobile mb-3" style="gap: 8px; flex-shrink: 0;">
                <div class="level-left" style="min-width: 0; flex: 1;">
                    <div class="level-item" style="min-width: 0; justify-content: flex-start;">
                        <span class="icon-text has-text-dark" style="min-width: 0;">
                            <span class="icon is-small mr-1" style="flex-shrink: 0;"><i class="fas fa-sliders"></i></span>
                            <h2 class="title is-6 mb-0" style="overflow-wrap: anywhere;">
                                <?= htmlspecialchars($config->title, ENT_QUOTES, 'UTF-8') ?>
                            </h2>
                        </span>
                    </div>
                </div>
                <div class="level-right" style="flex-shrink: 0; gap: 8px;">
                    <?php if ($config->resetUrl !== ''): ?>
                        <div class="level-item">
                            <a href="<?= htmlspecialchars($config->resetUrl, ENT_QUOTES, 'UTF-8') ?>" class="button is-small is-ghost p-0">
                                <span class="icon is-small"><i class="fas fa-rotate-left"></i></span>
                                <span>Réinitialiser</span>
                            </a>
                        </div>
                    <?php endif; ?>
                    <div class="level-item criteria-modal-close">
                        <button type="button" class="delete" aria-label="Fermer" data-crit-close-modal></button>
                    </div>
                </div>
            </div>

            <div
                    class="criteria-scroll-body pr-1"
                    style="flex: 1 1 auto; min-height: 0; max-height: <?= htmlspecialchars($config->maxHeight, ENT_QUOTES, 'UTF-8') ?>; max-width: 100%; overflow-y: auto; overflow-x: hidden; box-sizing: border-box;"
            >
                <div class="mb-3" style="min-width: 0; max-width: 100%;">
                    <p class="menu-label mb-2">Critères actifs</p>
                    <div data-active-criteria-tags class="tags mb-0" style="gap: 4px; max-width: 100%;"></div>
                    <p class="help is-size-7 has-text-grey mt-1" data-criteria-empty-hint>
                        Aucun critère supplémentaire sélectionné.
                    </p>
                </div>

                <hr class="my-3">

                <div class="message is-light is-small mb-4" style="max-width: 100%; overflow: hidden;">
                    <div class="message-body p-3" style="max-width: 100%;">
                        <div class="field mb-2" style="min-width: 0;">
                            <label class="label is-small" for="<?= $componentId ?>-key">
                                <?= htmlspecialchars($config->searchLabel, ENT_QUOTES, 'UTF-8') ?>
                            </label>
                            <div class="control is-expanded" style="min-width: 0;">
                                <div class="select is-small is-fullwidth" style="max-width: 100%;">
                                    <select id="<?= $componentId ?>-key" data-crit-key style="max-width: 100%;">
                                        <?php foreach ($config->fields as $key => $label): ?>
                                            <option value="<?= htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="field mb-2" style="min-width: 0;">
                            <label class="label is-small" for="<?= $componentId ?>-op">Opérateur</label>
                            <div class="control is-expanded" style="min-width: 0;">
                                <div class="select is-small is-fullwidth" style="max-width: 100%;">
                                    <select id="<?= $componentId ?>-op" data-crit-op style="max-width: 100%;">
                                        <?php foreach ($initialOperators as $opKey => $opLabel): ?>
                                            <option value="<?= htmlspecialchars((string) $opKey, ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars((string) $opLabel, ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="field mb-3" data-crit-single-wrapper style="min-width: 0;">
                            <label class="label is-small" for="<?= $componentId ?>-value">Valeur</label>
                            <div class="control has-icons-left" style="min-width: 0;">
                                <input
                                        id="<?= $componentId ?>-value"
                                        class="input is-small"
                                        type="text"
                                        placeholder="<?= htmlspecialchars($config->searchPlaceholder, ENT_QUOTES, 'UTF-8') ?>"
                                        data-crit-value
                                        style="min-width: 0; max-width: 100%;"
                                >
                                <span class="icon is-small is-left">
                                    <i class="fas fa-magnifying-glass"></i>
                                </span>
                            </div>
                        </div>

                        <div class="field mb-3 is-hidden" data-crit-between-wrapper style="min-width: 0;">
                            <label class="label is-small">Bornes</label>
                            <div class="field is-grouped mb-0" style="gap: 6px; min-width: 0;">
                                <div class="control is-expanded" style="min-width: 0;">
                                    <input class="input is-small" type="text" placeholder="Min" data-crit-min style="min-width: 0; width: 100%;">
                                </div>
                                <div class="control is-expanded" style="min-width: 0;">
                                    <input class="input is-small" type="text" placeholder="Max" data-crit-max style="min-width: 0; width: 100%;">
                                </div>
                            </div>
                        </div>

                        <div class="field mb-0">
                            <div class="control">
                                <button type="button" class="button is-small is-link is-light is-outlined is-fullwidth" data-crit-add-btn>
                                    <span class="icon is-small"><i class="fas fa-plus"></i></span>
                                    <span><?= htmlspecialchars($config->addButtonLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <?php foreach ($config->options as $groupIndex => $group): ?>
                    <?php $type = (string) ($group['type'] ?? 'single'); ?>

                    <?php if ($type === 'list'): ?>
                        <?php
                        $groupLabel = (string) ($group['groupLabel'] ?? 'Options');
                        $groupField = (string) ($group['field'] ?? 'option');
                        $groupOp = (string) ($group['operator'] ?? 'equals');
                        $items = is_array($group['items'] ?? null) ? $group['items'] : [];
                        $selected = is_array($group['selected'] ?? null) ? $group['selected'] : [];
                        $inputType = !empty($group['multiple']) ? 'checkbox' : 'radio';
                        $radioName = $componentId . '-group-' . $groupIndex;
                        ?>
                        <nav class="menu mb-4" style="max-width: 100%;" aria-label="<?= htmlspecialchars($groupLabel, ENT_QUOTES, 'UTF-8') ?>">
                            <p class="menu-label mb-2" style="overflow-wrap: anywhere;">
                                <?= htmlspecialchars($groupLabel, ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <div class="is-flex is-flex-wrap-wrap" style="gap: 6px; max-width: 100%;">
                                <?php foreach ($items as $itemValue => $itemLabel): ?>
                                    <?php
                                    $valStr = (string) $itemValue;
                                    $lblStr = (string) $itemLabel;
                                    $isChecked = in_array($itemValue, $selected, false) || in_array($valStr, array_map('strval', $selected), true);
                                    ?>
                                    <label class="checkbox is-flex is-align-items-center is-size-7 py-1 px-2" style="gap: 6px; cursor: pointer; max-width: 100%; border: 1px solid #ededed; border-radius: 4px;">
                                        <input
                                                type="<?= $inputType ?>"
                                                <?php if ($inputType === 'radio'): ?>name="<?= htmlspecialchars($radioName, ENT_QUOTES, 'UTF-8') ?>"<?php endif; ?>
                                                value="<?= htmlspecialchars($valStr, ENT_QUOTES, 'UTF-8') ?>"
                                                data-option-list-input
                                                data-crit-key-option="<?= htmlspecialchars($groupField, ENT_QUOTES, 'UTF-8') ?>"
                                                data-crit-op-option="<?= htmlspecialchars($groupOp, ENT_QUOTES, 'UTF-8') ?>"
                                                data-crit-label-option="<?= htmlspecialchars($lblStr, ENT_QUOTES, 'UTF-8') ?>"
                                                style="flex-shrink: 0;"
                                                <?= $isChecked ? 'checked' : '' ?>
                                        >
                                        <span style="min-width: 0; overflow-wrap: anywhere;"><?= htmlspecialchars($lblStr, ENT_QUOTES, 'UTF-8') ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </nav>
                    <?php else: ?>
                        <?php
                        $optValue = (string) ($group['value'] ?? '');
                        $optLabel = (string) ($group['label'] ?? $optValue);
                        $optField = (string) ($group['field'] ?? 'option');
                        $optOp = (string) ($group['operator'] ?? 'equals');
                        $optCount = $group['count'] ?? null;
                        ?>
                        <div class="field mb-3" style="min-width: 0;">
                            <div class="control" style="min-width: 0;">
                                <button
                                        type="button"
                                        class="button is-small is-white is-fullwidth is-justify-content-space-between"
                                        style="border: 1px solid #dbdbdb; max-width: 100%; height: auto; white-space: normal; text-align: left;"
                                        data-single-option
                                        data-crit-key-option="<?= htmlspecialchars($optField, ENT_QUOTES, 'UTF-8') ?>"
                                        data-crit-op-option="<?= htmlspecialchars($optOp, ENT_QUOTES, 'UTF-8') ?>"
                                        data-crit-value-option="<?= htmlspecialchars($optValue, ENT_QUOTES, 'UTF-8') ?>"
                                        data-crit-label-option="<?= htmlspecialchars($optLabel, ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    <span class="icon-text" style="min-width: 0; flex: 1;">
                                        <span class="icon is-small has-text-link" style="flex-shrink: 0;"><i class="fas fa-filter"></i></span>
                                        <span style="min-width: 0; overflow-wrap: anywhere;"><?= htmlspecialchars($optLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                    </span>
                                    <?php if ($optCount !== null): ?>
                                        <span class="tag is-rounded is-light ml-2" style="flex-shrink: 0;"><?= (int) $optCount ?></span>
                                    <?php endif; ?>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div style="flex-shrink: 0;">
                <hr class="my-3">

                <div class="field mb-0">
                    <div class="control">
                        <button
                                type="submit"
                                <?php if ($formAttrId !== ''): ?>form="<?= htmlspecialchars($formAttrId, ENT_QUOTES, 'UTF-8') ?>"<?php endif; ?>
                                class="button is-small is-primary is-fullwidth"
                                data-crit-submit-btn
                        >
                            <span class="icon is-small"><i class="fas fa-check"></i></span>
                            <span>Enregistrer</span>
                        </button>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
    (() => {
        const initCriteriaBar = () => {
            const root = document.getElementById(<?= json_encode($componentId, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
            if (!root || root.dataset.critInitialized === '1') return;
            root.dataset.critInitialized = '1';

            const trigger = root.querySelector('.criteria-mobile-trigger');
            const searchAnchor = document.querySelector('.criteria-filter-anchor');
            if (trigger && searchAnchor) {
                searchAnchor.appendChild(trigger);
            }

            const openBtn = (trigger && trigger.querySelector('[data-crit-open-modal]'))
                || root.querySelector('[data-crit-open-modal]');
            const modal = root.querySelector('[data-crit-modal]');
            const closeEls = root.querySelectorAll('[data-crit-close-modal]');

            const setModalOpen = (open) => {
                if (!modal) return;
                modal.classList.toggle('is-active', open);
                if (openBtn) {
                    openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                }
                document.documentElement.classList.toggle('is-clipped', open);
            };

            if (openBtn) {
                openBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    setModalOpen(true);
                });
            }

            closeEls.forEach((el) => {
                el.addEventListener('click', (e) => {
                    e.preventDefault();
                    setModalOpen(false);
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal && modal.classList.contains('is-active')) {
                    setModalOpen(false);
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024 && modal && modal.classList.contains('is-active')) {
                    setModalOpen(false);
                }
            }, { passive: true });

            const resolveForm = (selector) => {
                if (selector && selector.trim() !== '') {
                    const trimmed = selector.trim();
                    try {
                        const matched = document.querySelector(trimmed);
                        if (matched && matched.tagName === 'FORM') return matched;
                        if (matched && matched.closest('form')) return matched.closest('form');
                    } catch (_) {}
                    const cleanId = trimmed.replace(/^#/, '');
                    const byId = document.getElementById(cleanId);
                    if (byId) {
                        return byId.tagName === 'FORM' ? byId : byId.closest('form');
                    }
                    const byName = document.querySelector(`form[name="${cleanId.replace(/"/g, '\\"')}"]`);
                    if (byName) return byName;
                }
                return searchAnchor ? searchAnchor.querySelector('form') : document.querySelector('form');
            };

            const form = resolveForm(root.dataset.formSelector || '');

            let opConfig = { default: {}, byField: {}, fieldLabels: {}, fieldTypes: {}, fieldConstraints: {} };
            try {
                opConfig = JSON.parse(root.dataset.operators || '{}');
            } catch (err) {
                console.error('Erreur parsing data-operators :', err);
            }

            const keySelect = root.querySelector('[data-crit-key]');
            const opSelect = root.querySelector('[data-crit-op]');
            const singleWrapper = root.querySelector('[data-crit-single-wrapper]');
            const betweenWrapper = root.querySelector('[data-crit-between-wrapper]');
            const valueInput = root.querySelector('[data-crit-value]');
            const minInput = root.querySelector('[data-crit-min]');
            const maxInput = root.querySelector('[data-crit-max]');
            const addBtn = root.querySelector('[data-crit-add-btn]');
            const tagsContainer = root.querySelector('[data-active-criteria-tags]');
            const emptyHint = root.querySelector('[data-criteria-empty-hint]');
            const submitBtn = root.querySelector('[data-crit-submit-btn]');

            const getFieldType = (fieldKey) => (opConfig.fieldTypes && opConfig.fieldTypes[fieldKey]) || 'text';

            const formatDisplayValue = (fieldKey, rawVal) => {
                const str = String(rawVal ?? '');
                if (getFieldType(fieldKey) === 'date' && /^\d{4}-\d{2}-\d{2}$/.test(str)) {
                    const [y, m, d] = str.split('-');
                    return `${d}/${m}/${y}`;
                }
                return str;
            };

            const syncInputTypes = (resetValues = false) => {
                const field = keySelect ? keySelect.value : '';
                const inputType = getFieldType(field);
                const isDateLike = inputType === 'date' || inputType === 'datetime-local';
                const allowedAttrs = ['min', 'max', 'step', 'maxlength', 'pattern', 'inputmode'];
                const constraints = (opConfig.fieldConstraints && opConfig.fieldConstraints[field]) || {};

                [valueInput, minInput, maxInput].forEach((input) => {
                    if (!input) return;
                    input.type = inputType;
                    if (resetValues) {
                        input.value = '';
                    }
                    if (isDateLike) {
                        input.placeholder = '';
                    }

                    allowedAttrs.forEach((attr) => {
                        if (attr === 'maxlength' && inputType === 'number') {
                            input.removeAttribute('maxlength');
                            return;
                        }

                        if (Object.prototype.hasOwnProperty.call(constraints, attr) && constraints[attr] !== '') {
                            input.setAttribute(attr, String(constraints[attr]));
                        } else {
                            input.removeAttribute(attr);
                        }
                    });
                });

                if (valueInput && !isDateLike) {
                    valueInput.placeholder = <?= json_encode($config->searchPlaceholder, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
                }
                if (minInput && !isDateLike) minInput.placeholder = 'Min';
                if (maxInput && !isDateLike) maxInput.placeholder = 'Max';
            };

            let criteria = [];
            try {
                const parsedInitial = JSON.parse(root.dataset.initialWhere || '[]');
                if (Array.isArray(parsedInitial)) {
                    criteria = parsedInitial.map((c) => {
                        if (c.op === 'between') {
                            return {
                                field: String(c.field || ''),
                                op: 'between',
                                min: String(c.min ?? ''),
                                max: String(c.max ?? ''),
                            };
                        }
                        const val = String(c.value ?? '');
                        const matchingInput = Array.from(root.querySelectorAll('[data-option-list-input]')).find(
                            (el) => (el.dataset.critKeyOption || 'option') === String(c.field || '')
                                && (el.dataset.critOpOption || 'equals') === String(c.op || 'equals')
                                && el.value === val
                        );
                        const matchingBtn = Array.from(root.querySelectorAll('[data-single-option]')).find(
                            (el) => (el.dataset.critKeyOption || 'option') === String(c.field || '')
                                && (el.dataset.critOpOption || 'equals') === String(c.op || 'equals')
                                && (el.dataset.critValueOption || '') === val
                        );
                        const label = (matchingInput && matchingInput.dataset.critLabelOption)
                            || (matchingBtn && matchingBtn.dataset.critLabelOption)
                            || val;

                        return {
                            field: String(c.field || ''),
                            op: String(c.op || 'equals'),
                            value: val,
                            label,
                            fromRadio: Boolean(matchingInput && matchingInput.type === 'radio'),
                        };
                    }).filter((c) => c.field !== '' && c.op !== '');
                }
            } catch (err) {
                console.error('Erreur parsing data-initial-where :', err);
            }

            const syncOperatorMode = () => {
                if (!opSelect) return;
                const isBetween = opSelect.value === 'between';
                if (singleWrapper) singleWrapper.classList.toggle('is-hidden', isBetween);
                if (betweenWrapper) betweenWrapper.classList.toggle('is-hidden', !isBetween);
            };

            const populateOperatorsForField = (fieldKey) => {
                if (!opSelect) return;
                const prevOp = opSelect.value;
                const ops = (opConfig.byField && opConfig.byField[fieldKey]) || opConfig.default || {};
                opSelect.innerHTML = '';
                Object.entries(ops).forEach(([opKey, opLabel]) => {
                    const opt = document.createElement('option');
                    opt.value = opKey;
                    opt.textContent = String(opLabel);
                    opSelect.appendChild(opt);
                });
                if (prevOp && Object.prototype.hasOwnProperty.call(ops, prevOp)) {
                    opSelect.value = prevOp;
                }
                syncOperatorMode();
            };

            if (keySelect) {
                keySelect.addEventListener('change', () => {
                    populateOperatorsForField(keySelect.value);
                    syncInputTypes(true);
                });
                populateOperatorsForField(keySelect.value);
                syncInputTypes(false);
            } else {
                syncOperatorMode();
                syncInputTypes(false);
            }

            if (opSelect) {
                opSelect.addEventListener('change', syncOperatorMode);
            }

            const opSymbolMap = {
                equals: '=',
                not_equals: '!=',
                inf: '<',
                sup: '>',
                between: '->',
            };

            const getOperatorSymbol = (opKey) => opSymbolMap[opKey] || opKey;
            const getFieldLabel = (fieldKey) => (opConfig.fieldLabels && opConfig.fieldLabels[fieldKey]) || fieldKey;

            const renderTags = () => {
                if (!tagsContainer) return;
                tagsContainer.innerHTML = '';

                criteria.forEach((item, index) => {
                    const tag = document.createElement('button');
                    tag.type = 'button';
                    tag.className = 'tag is-info is-light is-size-7';
                    tag.style.gap = '6px';
                    tag.style.cursor = 'pointer';
                    tag.style.border = '0';
                    tag.title = 'Cliquer pour retirer ce critère';
                    tag.setAttribute('aria-label', 'Retirer ce critère');

                    const text = document.createElement('span');
                    const fieldLabel = getFieldLabel(item.field);
                    const opSymbol = getOperatorSymbol(item.op);

                    if (item.op === 'between') {
                        const minDisp = formatDisplayValue(item.field, item.min ?? '');
                        const maxDisp = formatDisplayValue(item.field, item.max ?? '');
                        text.textContent = `${fieldLabel} ${minDisp} ${opSymbol} ${maxDisp}`;
                    }
                    if(item.op === 'exists'){
                        const valDisp = formatDisplayValue(item.field, item.label ?? item.value ?? '');
                        text.textContent = `${valDisp}`
                    }


                    else {
                        const valDisp = formatDisplayValue(item.field, item.label ?? item.value ?? '');
                        text.textContent = `${fieldLabel} ${opSymbol} ${valDisp}`;
                    }

                    const icon = document.createElement('span');
                    icon.className = 'icon is-small';
                    icon.setAttribute('aria-hidden', 'true');
                    icon.innerHTML = '<i class="fas fa-xmark"></i>';

                    tag.appendChild(text);
                    tag.appendChild(icon);

                    tag.addEventListener('click', () => {
                        criteria.splice(index, 1);
                        renderTags();
                    });

                    tagsContainer.appendChild(tag);
                });

                if (emptyHint) {
                    emptyHint.classList.toggle('is-hidden', criteria.length > 0);
                }
            };


            const syncHiddenInputsToForm = () => {
                if (!form) return;
                form.querySelectorAll('input[data-criteria-generated="1"]').forEach((el) => el.remove());

                criteria.forEach((item) => {
                    const field = String(item.field || '').trim();
                    const op = String(item.op || 'equals').trim();
                    if (!field || !op) return;

                    const addHidden = (name, val) => {
                        if (val === undefined || val === null || String(val).trim() === '') return;
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = name;
                        input.value = String(val).trim();
                        input.setAttribute('data-criteria-generated', '1');
                        form.appendChild(input);
                    };

                    if (op === 'between') {
                        addHidden(`where[between][${field}][min][]`, item.min ?? '');
                        addHidden(`where[between][${field}][max][]`, item.max ?? '');
                    } else {
                        addHidden(`where[${op}][${field}][]`, item.value ?? '');
                    }
                });
            };

            if (addBtn) {
                addBtn.addEventListener('click', () => {
                    const field = keySelect ? keySelect.value : '';
                    const op = opSelect ? opSelect.value : 'equals';
                    if (!field) return;

                    if (op === 'between') {
                        if (minInput && minInput.value.trim() !== '' && !minInput.reportValidity()) return;
                        if (maxInput && maxInput.value.trim() !== '' && !maxInput.reportValidity()) return;

                        const minVal = minInput ? minInput.value.trim() : '';
                        const maxVal = maxInput ? maxInput.value.trim() : '';
                        if (minVal === '' && maxVal === '') return;
                        criteria.push({ field, op, min: minVal, max: maxVal });
                        if (minInput) minInput.value = '';
                        if (maxInput) maxInput.value = '';
                    } else {
                        if (valueInput && !valueInput.reportValidity()) return;

                        const val = valueInput ? valueInput.value.trim() : '';
                        if (val === '') return;
                        criteria.push({ field, op, value: val });
                        if (valueInput) valueInput.value = '';
                    }

                    renderTags();
                });
            }

            root.querySelectorAll('[data-single-option]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const field = btn.dataset.critKeyOption || 'option';
                    const op = btn.dataset.critOpOption || 'equals';
                    const value = btn.dataset.critValueOption || '';
                    const label = btn.dataset.critLabelOption || value;
                    if (value === '') return;

                    const exists = criteria.some((c) => c.field === field && c.op === op && c.value === value);
                    if (!exists) {
                        criteria.push({ field, op, value, label });
                        renderTags();
                    }
                });
            });

            root.querySelectorAll('[data-option-list-input]').forEach((input) => {
                const field = input.dataset.critKeyOption || 'option';
                const op = input.dataset.critOpOption || 'equals';
                input.checked = criteria.some((c) => c.field === field && c.op === op && c.value === input.value);

                input.addEventListener('change', () => {
                    const value = input.value;
                    const label = input.dataset.critLabelOption || value;

                    if (input.type === 'radio') {
                        criteria = criteria.filter((c) => !(c.field === field && c.op === op && c.fromRadio));
                        if (input.checked) {
                            criteria.push({ field, op, value, label, fromRadio: true });
                        }
                    } else if (input.checked) {
                        if (!criteria.some((c) => c.field === field && c.op === op && c.value === value)) {
                            criteria.push({ field, op, value, label });
                        }
                    } else {
                        criteria = criteria.filter((c) => !(c.field === field && c.op === op && c.value === value));
                    }
                    renderTags();
                });
            });

            renderTags();

            if (submitBtn) {
                submitBtn.addEventListener('click', (event) => {
                    syncHiddenInputsToForm();
                    setModalOpen(false);
                    if (form && typeof form.requestSubmit === 'function') {
                        event.preventDefault();
                        form.requestSubmit();
                    }
                });
            }

            if (form) {
                form.addEventListener('submit', () => {
                    syncHiddenInputsToForm();
                });
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCriteriaBar);
        } else {
            initCriteriaBar();
        }
    })();
</script>