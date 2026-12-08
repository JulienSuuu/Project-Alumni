<?php

namespace WebApp\HTML\DataObject;

final class ActionItemConfig
{
    public function __construct(
        public readonly string $label,
        public readonly string $icon,
        public readonly string $extraClasses,
        public readonly bool $askedToBeArchive,
        public readonly ?string $url = null,
        public readonly ?string $modalId = null,
    ) {}
}