<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use finfo;
use WebApp\HTML\Form\ConstraintType;

final readonly class ValidProfilPhoto implements FormConstraint
{
    /**
     * @param list<string> $allowedMimeTypes
     */
    public function __construct(
        private int    $maxSizeBytes = 2_097_152,
        private array  $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'],
        private int    $maxWidth = 4096,
        private int    $maxHeight = 4096,
        private string $message = 'Photo de profil non valide',
    ) {}

    public function isValid(mixed $value): bool
    {
        if (!is_string($value) || trim($value) === '') {
            return false;
        }

        if (!is_file($value) || !is_readable($value)) {
            return false;
        }

        $size = @filesize($value);
        if ($size === false || $size <= 0 || $size > $this->maxSizeBytes) {
            return false;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->file($value);
        if (!is_string($realMime) || !in_array($realMime, $this->allowedMimeTypes, true)) {
            return false;
        }

        $imageInfo = @getimagesize($value);
        if ($imageInfo === false) {
            return false;
        }

        [$width, $height] = $imageInfo;

        return $width > 0
            && $height > 0
            && $width <= $this->maxWidth
            && $height <= $this->maxHeight;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return array<string, string|int|bool>
     */
    public function getHtmlAttributes(): array
    {
        if ($this->allowedMimeTypes === []) {
            return [];
        }

        return [
            ConstraintType::ACCEPT->value => implode(',', $this->allowedMimeTypes),
        ];
    }
}