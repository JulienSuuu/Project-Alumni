<?php

namespace WebApp\Services;

use finfo;
use Random\RandomException;
use RuntimeException;
use WebApp\Attributes\Value;
use WebApp\Exceptions\InputException;

class AvatarService
{
    private const array MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public function __construct(
        #[Value('avatar_upload_dir')] private readonly string $uploadDir = 'web/uploads/avatars',
        #[Value('avatar_public_prefix')] private readonly string $publicPrefix = 'uploads/avatars',
    ) {}

    /**
     * @throws InputException
     * @throws RandomException
     */
    public function remplacerPhoto(string $tmpName, int|string $userId, ?string $anciennePhoto = null): string
    {
        if (!is_uploaded_file($tmpName)) {
            throw new InputException("Photo de profil non valide.");
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->file($tmpName);
        $ext = is_string($realMime) ? (self::MIME_TO_EXT[$realMime] ?? null) : null;

        if ($ext === null) {
            throw new InputException("Format d'image non autorisé.");
        }

        $targetDir = $this->resolveUploadDir();

        if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            throw new RuntimeException("Impossible de créer le dossier de destination.");
        }

        $fileName = sprintf('avatar_%s_%s.%s', $userId, bin2hex(random_bytes(8)), $ext);
        $destination = $targetDir . '/' . $fileName;

        if (!move_uploaded_file($tmpName, $destination)) {
            throw new RuntimeException("Impossible d'enregistrer la photo de profil.");
        }

        $this->supprimerAnciennePhoto($anciennePhoto, $targetDir);

        return trim($this->publicPrefix, '/') . '/' . $fileName;
    }

    private function resolveUploadDir(): string
    {
        $dir = trim($this->uploadDir);
        if ($dir === '') {
            $dir = trim($this->publicPrefix);
        }

        if (str_starts_with($dir, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $dir)) {
            return rtrim(str_replace('\\', '/', $dir), '/');
        }

        $projectRoot = dirname(__DIR__, 2);
        $cleanRel = ltrim(str_replace('\\', '/', $dir), '/');

        if (str_starts_with($cleanRel, 'web/')) {
            return $projectRoot . '/' . $cleanRel;
        }

        return $projectRoot . '/web/' . $cleanRel;
    }

    private function supprimerAnciennePhoto(?string $anciennePhoto, string $targetDir): void
    {
        if ($anciennePhoto === null || $anciennePhoto === '') {
            return;
        }

        $prefix = trim($this->publicPrefix, '/') . '/';
        if (!str_starts_with($anciennePhoto, $prefix)) {
            return;
        }

        $baseName = basename($anciennePhoto);
        $realBase = realpath($targetDir);
        $realTarget = realpath($targetDir . '/' . $baseName);

        if ($realBase !== false && $realTarget !== false && str_starts_with($realTarget, $realBase . '/') && is_file($realTarget)) {
            @unlink($realTarget);
        }
    }
}