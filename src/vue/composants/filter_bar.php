<?php

use WebApp\HTML\DataObject\SelectFilter;
use WebApp\Services\UrlService;
use WebApp\HTML\UiHelper as UI;

/**
 * @var $filterConfig
 */

$selectCount = count($filterConfig->selects);
$searchCols  = match ($selectCount) {
    0       => 'is-10',
    1       => 'is-7',
    default => 'is-5',
};
$selectCols  = match ($selectCount) {
    1       => 'is-3',
    default => 'is-2',
};

$searchAriaLabel = $filterConfig->resolvedSearchAriaLabel();
$parPage         = max(1, $filterConfig->parPage);
?>
<div class="surface-card p-4 mb-4">
    <?php if ($filterConfig->flashPath !== null && is_file($filterConfig->flashPath)): ?>
        <?php require $filterConfig->flashPath; ?>
    <?php endif; ?>

    <form id="filter-form" action="<?= UI::e(UrlService::generateUrl($filterConfig->controller, $filterConfig->action)) ?>"
          method="GET">
        <?php if (!UrlService::canAccessWithUri()): ?>
            <input type="hidden" name="controlleur"
                   value="<?= UI::e($filterConfig->controller) ?>">
            <input type="hidden" name="action"
                   value="<?= UI::e($filterConfig->action, ) ?>">
        <?php endif; ?>
        <input type="hidden" name="parPage"
               value="<?= UI::e((string) $parPage) ?>">

        <div class="columns is-variable is-2 is-vcentered">
            <div class="column <?= $searchCols ?>">
                <div class="control has-icons-left">
                    <input class="input" type="text"
                           name="<?= UI::e($filterConfig->searchName) ?>"
                           aria-label="<?= UI::e($searchAriaLabel) ?>"
                           placeholder="<?= UI::e($filterConfig->searchPlaceholder) ?>"
                           value="<?= UI::e($filterConfig->searchValue) ?>">
                    <span class="icon is-small is-left">
                        <i class="fas fa-search"></i>
                    </span>
                </div>
            </div>

            <?php foreach ($filterConfig->selects as $select): ?>
                <?php
                if (!$select instanceof SelectFilter) {
                    continue;
                }
                $sAria = $select->resolvedAriaLabel();
                ?>
                <div class="column <?= $selectCols ?>">
                    <div class="select is-fullwidth">
                        <select name="<?= UI::e($select->name) ?>"
                                aria-label="<?= UI::e($sAria) ?>">
                            <option value=""><?= UI::e($select->placeholder) ?></option>
                            <?php foreach ($select->options as $optVal => $optLabel): ?>
                                <?php $optValStr = (string) $optVal; ?>
                                <option value="<?= UI::e($optValStr) ?>"
                                    <?= $select->value === $optValStr ? 'selected' : '' ?>>
                                    <?= UI::e($optLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="column is-2">
                <button type="submit" class="button btn-primary-custom is-fullwidth has-text-weight-semibold">
                    <?= UI::e($filterConfig->submitLabel) ?>
                </button>
            </div>
        </div>
    </form>
</div>