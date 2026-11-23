<?php

use WebApp\HTML\DataObject\TableHeaderConfig;
use WebApp\HTML\UiHelper as Ui;

/**
 * @var TableHeaderConfig $tableHeaderConfig
 */
$theadClassAttr = $tableHeaderConfig->theadClass !== ''
    ? ' class="' . Ui::e($tableHeaderConfig->theadClass) . '"'
    : '';
$trClassAttr = $tableHeaderConfig->trClass !== ''
    ? ' class="' . Ui::e($tableHeaderConfig->trClass) . '"'
    : '';
?>
<thead<?= $theadClassAttr ?>>
<tr<?= $trClassAttr ?>>
    <?php foreach ($tableHeaderConfig->columns as $col): ?>
        <?php
        $classes = trim($col->alignClass . ' ' . $col->extraClass);
        $classAttr = $classes !== '' ? ' class="' . Ui::e($classes) . '"' : '';
        $styleAttr = $col->style !== '' ? ' style="' . Ui::e($col->style) . '"' : '';

        if ($col->label === '' && $col->sortUrl === null && $col->sortIconHtml === '') {
            $inner = '';
        } elseif ($col->sortUrl !== null && $col->sortUrl !== '') {
            $iconPart = $col->sortIconHtml !== '' ? ' ' . $col->sortIconHtml : '';
            $inner = '<a href="' . Ui::e($col->sortUrl) . '" style="color: inherit;">'
                . Ui::e($col->label)
                . $iconPart
                . '</a>';
        } else {
            $iconPart = $col->sortIconHtml !== '' ? ' ' . $col->sortIconHtml : '';
            $inner = Ui::e($col->label) . $iconPart;
        }
        ?>
        <th<?= $classAttr ?><?= $styleAttr ?>><?= $inner ?></th>
    <?php endforeach; ?>
</tr>
</thead>
