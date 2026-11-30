<?php

use WebApp\HTML\DataObject\PaginationConfig;
use WebApp\HTML\View;
use WebApp\Services\UrlService;
use \WebApp\HTML\UiHelper as UI;

/**
 * @var PaginationConfig $pagination
 * @var ?View $view
 */
$baseUrl = UrlService::generateUrl($pagination->controller, $pagination->action);

$prevUrl = UrlService::generateUrl($pagination->controller, $pagination->action, [
    ...$pagination->queryParams,
    'page'    => $pagination->previousPage(),
    'parPage' => $pagination->parPage,
]);

$nextUrl = UrlService::generateUrl($pagination->controller, $pagination->action, [
    ...$pagination->queryParams,
    'page'    => $pagination->nextPage(),
    'parPage' => $pagination->parPage,
]);

$renderHiddenInputs = static function (string $name, mixed $value) use (&$renderHiddenInputs): void {
    if (is_array($value)) {
        foreach ($value as $subKey => $subVal) {
            $nestedName = $name . '[' .  $subKey . ']';
            $renderHiddenInputs($nestedName, $subVal);
        }
        return;
    }

    if (!is_scalar($value)) {
        return;
    }

    $escapedName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $escapedVal = htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    echo "<input type=\"hidden\" name=\"{$escapedName}\" value=\"{$escapedVal}\">\n";
};
?>
<div class="p-4 is-flex is-justify-content-space-between is-align-items-center is-flex-wrap-wrap"
     style="border-top: 1px solid #E5E7EB; background-color: #F9FAFB; border-radius: 0 0 8px 8px;">
    <form action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>" method="GET" class="is-flex is-align-items-center">
        <?php if (!UrlService::canAccessWithUri()): ?>
            <input type="hidden" name="controlleur" value="<?= htmlspecialchars($pagination->controller, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="<?= htmlspecialchars($pagination->action, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <?php foreach ($pagination->queryParams as $key => $val): ?>
            <?php $renderHiddenInputs((string) $key, $val); ?>
        <?php endforeach; ?>

        <span class="is-size-7 text-secondary-custom mr-2">Afficher par page :</span>
        <div class="select is-small">
            <select name="parPage" aria-label="Nombre d'éléments par page" onchange="this.form.submit()">
                <?php foreach ($pagination->pageSizes as $size): ?>
                    <?php $sizeInt = (int) $size; ?>
                    <option value="<?= $sizeInt ?>" <?= $pagination->parPage === $sizeInt ? 'selected' : '' ?>>
                        <?= $sizeInt ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <form action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>" method="GET" class="is-flex is-align-items-center">
        <?php if (!UrlService::canAccessWithUri()): ?>
            <input type="hidden" name="controlleur" value="<?= htmlspecialchars($pagination->controller, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="<?= htmlspecialchars($pagination->action, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <?php foreach ($pagination->queryParams as $key => $val): ?>
            <?php $renderHiddenInputs((string) $key, $val); ?>
        <?php endforeach; ?>
        <input type="hidden" name="parPage" value="<?= htmlspecialchars((string) $pagination->parPage, ENT_QUOTES, 'UTF-8') ?>">

        <a href="<?= htmlspecialchars($prevUrl, ENT_QUOTES, 'UTF-8') ?>"
           class="button is-small is-white mr-2 <?= !$pagination->hasPreviousPage() ? 'is-link-disabled' : '' ?>"
            <?= !$pagination->hasPreviousPage() ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
            ◄ Précédent
        </a>

        <span class="is-size-7 text-secondary-custom mr-2">Page</span>
        <input class="input is-small mr-2 has-text-centered" type="number" name="page"
               aria-label="Numéro de page"
               min="1" max="<?= htmlspecialchars((string) $pagination->totalPages, ENT_QUOTES, 'UTF-8') ?>"
               value="<?= htmlspecialchars((string) $pagination->pageActuelle, ENT_QUOTES, 'UTF-8') ?>"
               style="width: 55px;">
        <span class="is-size-7 text-secondary-custom mr-2">sur <?= htmlspecialchars((string) $pagination->totalPages, ENT_QUOTES, 'UTF-8') ?></span>

        <button type="submit" class="button is-small is-light mr-2">Aller</button>

        <a href="<?= htmlspecialchars($nextUrl, ENT_QUOTES, 'UTF-8') ?>"
           class="button is-small is-white <?= !$pagination->hasNextPage() ? 'is-link-disabled' : '' ?>"
            <?= !$pagination->hasNextPage() ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
            Suivant ►
        </a>
    </form>
</div>


