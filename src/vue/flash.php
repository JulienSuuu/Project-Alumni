<?php

declare(strict_types=1);

use WebApp\Lib\Session;

$session = Session::getInstance();

/**
 * Aplatit récursivement les messages (string, array, array d'arrays) en liste de chaînes.
 *
 * @return list<string>
 */
$flattenFlashMessages = static function (mixed $raw) use (&$flattenFlashMessages): array {
    if ($raw === null) {
        return [];
    }

    if (is_string($raw) || is_int($raw) || is_float($raw)) {
        $str = trim((string) $raw);
        return $str !== '' ? [$str] : [];
    }

    if (is_array($raw)) {
        $messages = [];
        foreach ($raw as $item) {
            foreach ($flattenFlashMessages($item) as $msg) {
                $messages[] = $msg;
            }
        }
        return $messages;
    }

    return [];
};

/**
 * @param list<string> $messages
 */
$renderFlashBox = static function (string $bulmaColorClass, array $messages): void {
    if ($messages === []) {
        return;
    }
    ?>
    <div class="notification <?= htmlspecialchars($bulmaColorClass, ENT_QUOTES, 'UTF-8') ?> is-light mb-4">
        <button type="button" class="delete" onclick="this.parentElement.style.display='none';"></button>
        <?php if (count($messages) === 1): ?>
            <?= htmlspecialchars($messages[0], ENT_QUOTES, 'UTF-8') ?>
        <?php else: ?>
            <ul class="mb-0">
                <?php foreach ($messages as $msg): ?>
                    <li><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php
};

$flashTypes = [
        'flash_success' => 'is-success',
        'flash_erreur'  => 'is-danger',
        'flash_warning' => 'is-warning',
        'flash_info'    => 'is-info',
];

foreach ($flashTypes as $sessionKey => $colorClass) {
    $rawFlash = $session->popOrNull($sessionKey);
    $messages = $flattenFlashMessages($rawFlash);
    $renderFlashBox($colorClass, $messages);
}