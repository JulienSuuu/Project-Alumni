<?php

namespace WebApp\Attributes\form;
use Attribute;
use finfo;

#[Attribute(Attribute::TARGET_PROPERTY)]
class ValidProfilPhoto extends FormConstraint
{
    public function __construct(
        string $message = "Photo de profil non valide",
        public int $maxSizeBytes = 2_097_152,
        public array $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'],
        public int $maxWidth = 4096,
        public int $maxHeight = 4096,
    ) {
        parent::__construct($message);
    }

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
        if ($width <= 0 || $height <= 0 || $width > $this->maxWidth || $height > $this->maxHeight) {
            return false;
        }

        return true;
    }
}