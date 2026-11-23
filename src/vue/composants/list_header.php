<?php

use WebApp\HTML\DataObject\PaginationConfig;

/**
 * @var string $titreListe
 * @var ?int $totalItems
 * @var ?PaginationConfig $pagination
 */

$titre        = $titreListe ?? 'Éléments';
$pageActuelle = $pagination?->pageActuelle ?? 1;
$totalPages   = $pagination?->totalPages ?? 1;
$totalCount   = max(0, $totalItems ?? ($pagination?->totalItems ?? 0));
?>
<div class="p-4 is-flex is-justify-content-space-between is-align-items-center"
     style="border-bottom: 1px solid #E5E7EB;">
    <h2 class="title is-6 mb-0" style="color: #202733;">
        <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>
        (<?= htmlspecialchars((string) $totalCount, ENT_QUOTES, 'UTF-8') ?>)
    </h2>
    <span class="is-size-7 text-secondary-custom">
        Page <?= htmlspecialchars((string) $pageActuelle, ENT_QUOTES, 'UTF-8') ?>
        sur <?= htmlspecialchars((string) $totalPages, ENT_QUOTES, 'UTF-8') ?>
    </span>
</div>
