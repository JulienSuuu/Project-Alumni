<?php


/**
 * @var ActionMenuConfig $actionMenuConfig
 */

use WebApp\HTML\DataObject\ActionMenuConfig;
?>
<div class="buttons are-small is-centered is-nowrap mb-0" style="gap: 4px;">
    <?php foreach ($actionMenuConfig->items as $item): ?>
        <?php if ($item->url !== null): ?>
        <div style="max-width:33px;">
            <a href="<?= htmlspecialchars($item->url, ENT_QUOTES, 'UTF-8') ?>"
                class="button <?= htmlspecialchars($item->extraClasses, ENT_QUOTES, 'UTF-8') ?>"
                title="<?= htmlspecialchars($item->label, ENT_QUOTES, 'UTF-8') ?>"
                style="z-index:5; ">
                <span class="icon is-small">
                    <i class="<?= htmlspecialchars($item->icon, ENT_QUOTES, 'UTF-8') ?>"></i>
                    <?php if ($item->askedToBeArchive): ?>
                        <a href="<?= htmlspecialchars($item->url, ENT_QUOTES, 'UTF-8') ?>"
                           class="button <?= htmlspecialchars($item->extraClasses, ENT_QUOTES, 'UTF-8') ?> is-rounded"
                           title="<?= htmlspecialchars($item->label, ENT_QUOTES, 'UTF-8') ?>"
                           style="position: relative; z-index:10;right:10px; width: 17px; height: 17px; padding: 0; cursor: pointer;box-shadow: 0 2px 6px rgba(0,0,0,0.12);">
                <span class="icon is-size-7 is-left" >
                    <i class="fas fa-plus"></i>
                </span>
                    </a>
                    <?php endif; ?>
                </span>
            </a>
        </div>
        <?php elseif ($item->modalId !== null): ?>
            <button type="button"
                    class="button <?= htmlspecialchars($item->extraClasses, ENT_QUOTES, 'UTF-8') ?>"
                    title="<?= htmlspecialchars($item->label, ENT_QUOTES, 'UTF-8') ?>"
                    onclick="document.getElementById('<?= htmlspecialchars($item->modalId, ENT_QUOTES, 'UTF-8') ?>').showModal()">
                <span class="icon is-small">
                    <i class="<?= htmlspecialchars($item->icon, ENT_QUOTES, 'UTF-8') ?>"></i>
                </span>
            </button>

        <?php endif; ?>

    <?php endforeach; ?>

</div>
