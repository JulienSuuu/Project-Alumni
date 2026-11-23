<?php

namespace WebApp\HTML\DataObject;

final class ConfirmDialogConfig
{
    /**
     * @param array<string, string> $hiddenInputs
     */
    public function __construct(
        public readonly string $id,
        public readonly string $title,
        public readonly string $message,
        public readonly string $subject,
        public readonly string $actionUrl,
        public readonly array $hiddenInputs = [],
        public readonly ?string $warningMessage = null,
        public readonly string $confirmLabel = 'Confirmer',
        public readonly string $cancelLabel = 'Annuler',
        public readonly string $confirmButtonClass = 'btn-danger-custom',
    ) {}
}