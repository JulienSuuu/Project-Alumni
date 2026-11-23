<?php

use WebApp\HTML\DataObject\ConfirmDialogConfig;

/**
 * @var ConfirmDialogConfig $dialogConfig
 */
$dialogId = htmlspecialchars($dialogConfig->id, ENT_QUOTES, 'UTF-8');
?>
<dialog id="<?= $dialogId ?>" class="user-modal has-text-left">
    <div class="p-4 is-flex is-justify-content-space-between is-align-items-center" style="border-bottom: 1px solid #E5E7EB; background-color: #F9FAFB;">
        <h3 class="title is-5 mb-0" style="color: #202733;">
            <?= htmlspecialchars($dialogConfig->title, ENT_QUOTES, 'UTF-8') ?>
        </h3>
        <button type="button" class="delete" onclick="document.getElementById('<?= $dialogId ?>').close()"></button>
    </div>

    <div class="p-5">
        <p class="mb-3"><?= htmlspecialchars($dialogConfig->message, ENT_QUOTES, 'UTF-8') ?></p>

        <?php if ($dialogConfig->subject !== ''): ?>
            <p class="has-text-weight-bold mb-4" style="color: #202733; font-size: 1.05rem;">
                <?= htmlspecialchars($dialogConfig->subject, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($dialogConfig->warningMessage !== null): ?>
            <div class="notification is-danger is-light is-size-7 mb-0">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <?= htmlspecialchars($dialogConfig->warningMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="p-4 is-flex is-justify-content-flex-end is-align-items-center" style="border-top: 1px solid #E5E7EB; background-color: #F9FAFB; gap: 8px;">
        <form action="<?= htmlspecialchars($dialogConfig->actionUrl, ENT_QUOTES, 'UTF-8') ?>" method="POST">
            <?php foreach ($dialogConfig->hiddenInputs as $name => $value): ?>
                <input type="hidden"
                       name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                       value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>">
            <?php endforeach; ?>
            <button type="submit" class="button is-small <?= htmlspecialchars($dialogConfig->confirmButtonClass, ENT_QUOTES, 'UTF-8') ?> has-text-weight-semibold">
                <?= htmlspecialchars($dialogConfig->confirmLabel, ENT_QUOTES, 'UTF-8') ?>
            </button>
        </form>
        <button type="button" class="button is-small is-light" onclick="document.getElementById('<?= $dialogId ?>').close()">
            <?= htmlspecialchars($dialogConfig->cancelLabel, ENT_QUOTES, 'UTF-8') ?>
        </button>
    </div>
</dialog>
